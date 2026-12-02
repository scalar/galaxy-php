<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Core;

use ScalarGalaxyNode\Core\Exceptions\WebhookException;

/**
 * Verifies a Standard Webhooks signature with PHP's built-in functions alone.
 *
 * A delivery carries `webhook-id`, `webhook-timestamp` and `webhook-signature` headers, and the
 * signature is a base64 HMAC-SHA256 over `"{id}.{timestamp}.{body}"`, keyed with the signing secret
 * (https://github.com/standard-webhooks/standard-webhooks). A helper whose API signs with another
 * HMAC digest, under other header names or with another replay window, passes those to `verify()`.
 *
 * Every failure throws a `WebhookException` whose message says which check failed; the generated
 * webhook service wraps it as the `previous` of its own `WebhookException`.
 *
 * @internal
 */
final class WebhookVerifier
{
    private const SECRET_PREFIX = 'whsec_';

    private const SIGNATURE_VERSION = 'v1';

    /**
     * How far, in seconds, a delivery's timestamp may sit from the current time in either direction,
     * when a helper configures no window of its own.
     *
     * Five minutes either way: a replayed delivery is refused once it is older than that, and one
     * stamped further ahead than ordinary clock skew is refused too, since accepting it would keep a
     * captured delivery replayable for longer.
     */
    private const TOLERANCE = 5 * 60;

    /**
     * The `hash_hmac` digests a signature may be computed with: every HMAC a webhook helper can be
     * configured with, and all of them built into PHP.
     */
    private const ALGORITHMS = ['sha1', 'sha256', 'sha512'];

    /**
     * Returns normally if any `v1` signature in `$headers` signs `$body`, and throws otherwise.
     *
     * Header names are matched exactly as written, so only lowercase keys are read; the generated
     * webhook services lowercase the caller's header names, and their own, before calling this.
     *
     * @param string $secret the signing secret, optionally prefixed with `whsec_`
     * @param array<array-key,string> $headers one string value per header name
     * @param int|null $now the current Unix time in seconds; `time()` when null
     * @param string $algorithm the `hash_hmac` digest the signature is computed with
     * @param string $idHeader the header carrying the delivery's id
     * @param string $timestampHeader the header carrying the delivery's Unix timestamp
     * @param string $signatureHeader the header carrying the delivery's signatures
     * @param int $tolerance how far, in seconds, the timestamp may sit from `$now` either way
     *
     * @throws WebhookException
     */
    public static function verify(
        // Redacted from stack traces on PHP 8.2+ (inert on 8.1): a failed delivery's exception is kept
        // as the service's `previous`, and an error tracker recording frame arguments would otherwise
        // store the signing secret for every forged or stale delivery an attacker sends.
        #[\SensitiveParameter]
        string $secret,
        string $body,
        array $headers,
        ?int $now = null,
        string $algorithm = 'sha256',
        string $idHeader = 'webhook-id',
        string $timestampHeader = 'webhook-timestamp',
        string $signatureHeader = 'webhook-signature',
        int $tolerance = self::TOLERANCE,
    ): void {
        // Checked up front so an unknown name fails as a `WebhookException` rather than `hash_hmac`'s
        // `ValueError`, and no digest outside the three a helper can be configured with (`md5`) is used.
        if (!in_array($algorithm, self::ALGORITHMS, true)) {
            throw new WebhookException(
                "Unsupported signature algorithm {$algorithm}",
            );
        }
        $key = self::signingKey($secret);

        if (
            !isset(
                $headers[$idHeader],
                $headers[$timestampHeader],
                $headers[$signatureHeader],
            )
        ) {
            throw new WebhookException('Missing required headers');
        }
        $id = $headers[$idHeader];
        $timestamp = self::checkTimestamp(
            $headers[$timestampHeader],
            $now ?? time(),
            $tolerance,
        );

        // The parsed timestamp is signed rather than the header's own text, so a sender's
        // `+1614265330` or `01614265330` signs as `1614265330`.
        $expected = base64_encode(hash_hmac(
            $algorithm,
            "{$id}.{$timestamp}.{$body}",
            $key,
            true,
        ));

        // A sender rotating its secret signs with every live key, so the header is a space-separated
        // list of `<version>,<signature>` entries and any one `v1` match accepts the delivery. An
        // entry of another version, or with no comma at all, is skipped rather than rejected.
        foreach (explode(' ', $headers[$signatureHeader]) as $entry) {
            $parts = explode(',', $entry, 2);
            if (count($parts) !== 2 || $parts[0] !== self::SIGNATURE_VERSION) {
                continue;
            }
            // `hash_equals` takes the same time however many leading characters match, so the
            // comparison does not tell an attacker how close a forged signature came.
            if (hash_equals($expected, $parts[1])) {
                return;
            }
        }

        throw new WebhookException('No matching signature found');
    }

    /**
     * The HMAC key a secret names: the `whsec_`-stripped body, base64-decoded.
     *
     * A sender prints the secret as `whsec_` followed by the base64 signing key, and the key is the
     * decoded bytes, not the text. Decoded strictly, so a secret with characters outside the base64
     * alphabet is refused instead of being decoded with them silently dropped, and an empty key is
     * refused as well: an HMAC keyed with no bytes is a signature anyone can compute.
     *
     * @throws WebhookException
     */
    private static function signingKey(
        #[\SensitiveParameter]
        string $secret,
    ): string {
        if (str_starts_with($secret, self::SECRET_PREFIX)) {
            $secret = substr($secret, strlen(self::SECRET_PREFIX));
        }
        $key = base64_decode($secret, true);
        if ($key === false || $key === '') {
            throw new WebhookException(
                'Webhook key must be a non-empty base64 secret',
            );
        }

        return $key;
    }

    /**
     * Parses the timestamp header and refuses one more than `$tolerance` seconds from `$now`.
     *
     * Parsed with `intval` as the Standard Webhooks PHP library parses it, so a header that is not a
     * number reads as `0` and is refused as too old rather than as malformed.
     *
     * @throws WebhookException
     */
    private static function checkTimestamp(
        string $header,
        int $now,
        int $tolerance,
    ): int {
        $timestamp = intval($header, 10);
        if ($timestamp < ($now - $tolerance)) {
            throw new WebhookException('Message timestamp too old');
        }
        if ($timestamp > ($now + $tolerance)) {
            throw new WebhookException('Message timestamp too new');
        }

        return $timestamp;
    }
}
