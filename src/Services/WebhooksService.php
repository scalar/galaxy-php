<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Services;

use ScalarGalaxyNode\Client;
use ScalarGalaxyNode\Core\Conversion;
use ScalarGalaxyNode\Core\Exceptions\WebhookException;
use ScalarGalaxyNode\Core\Util;
use ScalarGalaxyNode\Core\WebhookVerifier;
use ScalarGalaxyNode\ServiceContracts\WebhooksContract;
use ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent;
use ScalarGalaxyNode\Webhooks\UnwrapWebhookEvent;

final class WebhooksService implements WebhooksContract
{
    /**
     * @api
     */
    public WebhooksRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new WebhooksRawService($client);
    }

    /**
     * @api
     *
     * Unwraps a webhook event from its JSON representation.
     *
     * Verifies the Standard Webhooks signature first whenever a secret is available (`$secret`, or the client's), and then requires `$headers`; use `parseUnsafe()` for a payload already verified.
     *
     * @param array<string,string|list<string>>|null $headers
     *
     * @throws WebhookException
     */
    public function unwrap(
        string $body,
        ?array $headers = null,
        #[\SensitiveParameter]
        ?string $secret = null,
    ): NewPlanetWebhookEvent {
        $secret = ($secret ?? '') !== ''
            ? $secret
            : ($this->client->webhookSecret ?: null);
        if (!is_null($headers) || !is_null($secret)) {
            if (is_null($headers)) {
                throw new WebhookException(
                    'Webhook headers must not be null in order to unwrap',
                );
            }
            if (is_null($secret)) {
                throw new WebhookException(
                    'Webhook key must not be null in order to unwrap',
                );
            }
            $signingKey = base64_decode(
                str_starts_with($secret, 'whsec_')
                    ? substr($secret, 6)
                    : $secret,
                true,
            );
            if ($signingKey === false || $signingKey === '') {
                throw new WebhookException(
                    'Webhook key must be a non-empty base64 secret in order to unwrap',
                );
            }

            try {
                $flatHeaders = array_change_key_case(array_map(
                    fn(string|array $v): string => is_array($v)
                        ? $v[0] ?? ''
                        : $v,
                    $headers,
                ), CASE_LOWER);
                WebhookVerifier::verify($secret, $body, $flatHeaders);
            } catch (WebhookException $e) {
                throw new WebhookException(
                    'Could not verify webhook event signature',
                    previous: $e,
                );
            }
        }

        try {
            $decoded = Util::decodeJson($body);

            // @phpstan-ignore return.type
            return Conversion::coerce(
                UnwrapWebhookEvent::class,
                value: $decoded,
            );
        } catch (\Throwable $e) {
            throw new WebhookException(
                'Error parsing webhook body',
                previous: $e,
            );
        }
    }

    /**
     * @api
     *
     * Verifies that the payload was signed with the webhook key, throwing when it was not.
     *
     * `$secret` defaults to the client's `$webhookSecret`.
     *
     * @param array<string,string|list<string>> $headers
     *
     * @throws WebhookException
     */
    public function verifySignature(
        string $body,
        array $headers,
        #[\SensitiveParameter]
        ?string $secret = null,
    ): void {
        $secret = ($secret ?? '') !== ''
            ? $secret
            : ($this->client->webhookSecret ?: null);
        if (is_null($secret)) {
            throw new WebhookException(
                'Webhook key must not be null in order to verify a signature',
            );
        }
        $signingKey = base64_decode(
            str_starts_with($secret, 'whsec_') ? substr($secret, 6) : $secret,
            true,
        );
        if ($signingKey === false || $signingKey === '') {
            throw new WebhookException(
                'Webhook key must be a non-empty base64 secret in order to verify a signature',
            );
        }

        try {
            $flatHeaders = array_change_key_case(array_map(
                fn(string|array $v): string => is_array($v) ? $v[0] ?? '' : $v,
                $headers,
            ), CASE_LOWER);
            WebhookVerifier::verify($secret, $body, $flatHeaders);
        } catch (WebhookException $e) {
            throw new WebhookException(
                'Could not verify webhook event signature',
                previous: $e,
            );
        }
    }

    /**
     * @api
     *
     * Parses the payload into a typed event without verifying its signature.
     *
     * Only use this for a payload whose signature was already verified, or in tests.
     *
     * @throws WebhookException
     */
    public function parseUnsafe(string $body): NewPlanetWebhookEvent
    {
        try {
            $decoded = Util::decodeJson($body);

            // @phpstan-ignore return.type
            return Conversion::coerce(
                UnwrapWebhookEvent::class,
                value: $decoded,
            );
        } catch (\Throwable $e) {
            throw new WebhookException(
                'Error parsing webhook body',
                previous: $e,
            );
        }
    }
}
