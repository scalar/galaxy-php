<?php

declare(strict_types=1);

namespace ScalarGalaxyNode;

use Http\Discovery\Exception\NotFoundException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use ScalarGalaxyNode\Core\BaseClient;
use ScalarGalaxyNode\Core\Implementation\RequestLog;
use ScalarGalaxyNode\Core\Implementation\StreamingHttpClient;
use ScalarGalaxyNode\Core\Util;
use ScalarGalaxyNode\Services\AuthenticationService;
use ScalarGalaxyNode\Services\CelestialBodiesService;
use ScalarGalaxyNode\Services\PlanetsService;
use ScalarGalaxyNode\Services\WebhooksService;

/**
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
class Client extends BaseClient
{
    /**
     * Base URL of each named environment; the first is the default.
     */
    public const ENVIRONMENTS = [
        'production' => 'https://galaxy.scalar.com',
        'void' => 'https://void.scalar.com/',
    ];

    public string $bearerAuth;

    public string $basicAuthUsername;

    public string $basicAuthPassword;

    public string $apiKeyHeader;

    public string $apiKeyQuery;

    public string $apiKeyCookie;

    public string $oAuth2;

    public string $openIDConnect;

    public string $webhookSecret;

    /**
     * @api
     */
    public PlanetsService $planets;

    /**
     * @api
     */
    public CelestialBodiesService $celestialBodies;

    /**
     * @api
     */
    public AuthenticationService $authentication;

    /**
     * @api
     */
    public WebhooksService $webhooks;

    /**
     * @param RequestOpts|null $requestOptions
     * @param Environment|value-of<Environment>|null $environment
     */
    public function __construct(
        #[\SensitiveParameter]
        ?string $bearerAuth = null,
        #[\SensitiveParameter]
        ?string $basicAuthUsername = null,
        #[\SensitiveParameter]
        ?string $basicAuthPassword = null,
        #[\SensitiveParameter]
        ?string $apiKeyHeader = null,
        #[\SensitiveParameter]
        ?string $apiKeyQuery = null,
        #[\SensitiveParameter]
        ?string $apiKeyCookie = null,
        #[\SensitiveParameter]
        ?string $oAuth2 = null,
        #[\SensitiveParameter]
        ?string $openIDConnect = null,
        #[\SensitiveParameter]
        ?string $webhookSecret = null,
        #[\SensitiveParameter]
        ?string $baseUrl = null,
        RequestOptions|array|null $requestOptions = null,
        Environment|string|null $environment = null,
    ) {
        $this->bearerAuth = (string) (
            $bearerAuth ?? Util::getenv('BEARER_AUTH')
        );
        $this->basicAuthUsername = (string) (
            $basicAuthUsername ?? Util::getenv('BASIC_AUTH_USERNAME')
        );
        $this->basicAuthPassword = (string) (
            $basicAuthPassword ?? Util::getenv('BASIC_AUTH_PASSWORD')
        );
        $this->apiKeyHeader = (string) (
            $apiKeyHeader ?? Util::getenv('API_KEY_HEADER')
        );
        $this->apiKeyQuery = (string) (
            $apiKeyQuery ?? Util::getenv('API_KEY_QUERY')
        );
        $this->apiKeyCookie = (string) (
            $apiKeyCookie ?? Util::getenv('API_KEY_COOKIE')
        );
        $this->oAuth2 = (string) $oAuth2;
        $this->openIDConnect = (string) $openIDConnect;
        $this->webhookSecret = (string) (
            $webhookSecret ?? Util::getenv('SCALAR_WEBHOOK_SECRET')
        );

        $environment = $environment instanceof Environment
            ? $environment->value
            : $environment ?? 'production';
        if (!array_key_exists($environment, self::ENVIRONMENTS)) {
            throw new \InvalidArgumentException(sprintf(
                'Unknown environment "%s"; expected one of: %s.',
                $environment,
                implode(', ', array_keys(self::ENVIRONMENTS)),
            ));
        }

        $baseUrl ??= Util::getenv('SCALAR_BASE_URL')
        ?: self::ENVIRONMENTS[$environment];

        $options = RequestOptions::parse($requestOptions);

        try {
            $options->uriFactory ??= Psr17FactoryDiscovery::findUriFactory();
            $options->streamFactory ??=
                Psr17FactoryDiscovery::findStreamFactory();
            $options->requestFactory ??=
                Psr17FactoryDiscovery::findRequestFactory();
            $options->transporter ??= StreamingHttpClient::withoutRedirects(
                Psr18ClientDiscovery::find(),
            );
        } catch (NotFoundException $e) {
            throw new NotFoundException(
                'No PSR-18 HTTP client or PSR-17 factory found. Run `composer require guzzlehttp/guzzle` (or install any other PSR-18 client), or pass a client as the `transporter` request option and PSR-17 factories as `requestFactory`, `streamFactory` and `uriFactory`.',
                previous: $e,
            );
        }

        if (is_null($options->streamingTransporter)) {
            assert(!is_null($options->transporter));
            $options->streamingTransporter =
                new StreamingHttpClient($options->transporter);
        }

        /** @var array<string, string|null> $headers */
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => sprintf('ScalarGalaxy/PHP %s', VERSION),
            'X-Scalar-Lang' => 'php',
            'X-Scalar-Package-Version' => VERSION,
            'X-Scalar-Arch' => Util::machtype(),
            'X-Scalar-OS' => Util::ostype(),
            'X-Scalar-Runtime' => php_sapi_name(),
            'X-Scalar-Runtime-Version' => phpversion(),
        ];

        $customHeadersEnv = Util::getenv('SCALAR_CUSTOM_HEADERS');
        if (null !== $customHeadersEnv) {
            foreach (explode("\n", $customHeadersEnv) as $line) {
                $colon = strpos($line, ':');
                if (false !== $colon) {
                    $headers[trim(substr($line, 0, $colon))] = trim(substr(
                        $line,
                        $colon + 1,
                    ));
                }
            }
        }

        parent::__construct(
            headers: $headers,
            baseUrl: $baseUrl,
            options: $options,
        );

        $this->planets = new PlanetsService($this);
        $this->celestialBodies = new CelestialBodiesService($this);
        $this->authentication = new AuthenticationService($this);
        $this->webhooks = new WebhooksService($this);
    }

    /**
     * @api
     *
     * A copy of this client with `$requestOptions` merged over its own, sent to `$baseUrl` when
     * one is given. This client is left unchanged.
     *
     * @param RequestOpts|null $requestOptions
     */
    public function withOptions(
        RequestOptions|array|null $requestOptions = null,
        #[\SensitiveParameter]
        ?string $baseUrl = null,
    ): static {
        $client = clone $this;
        $client->options = RequestOptions::parse(
            $this->options,
            $requestOptions,
        )->withoutIdempotencyKey();

        $streaming = $this->options->streamingTransporter;
        $transporter = $client->options->transporter;
        if (
            null !== $transporter
            && $transporter !== $this->options->transporter
            && $streaming instanceof StreamingHttpClient
            && $streaming->inner === $this->options->transporter
            && $client->options->streamingTransporter === $streaming
        ) {
            $client->options->streamingTransporter = new StreamingHttpClient(
                $transporter,
            );
        }

        if (null !== $baseUrl) {
            assert(!is_null($client->options->uriFactory));
            $client->baseUrl = $client
                ->options
                ->uriFactory
                ->createUri($baseUrl);
        }

        $client->planets = new PlanetsService($client);
        $client->celestialBodies = new CelestialBodiesService($client);
        $client->authentication = new AuthenticationService($client);
        $client->webhooks = new WebhooksService($client);

        return $client;
    }

    /**
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        $properties = get_object_vars($this);
        foreach ([
            'bearerAuth',
            'basicAuthUsername',
            'basicAuthPassword',
            'apiKeyHeader',
            'apiKeyQuery',
            'apiKeyCookie',
            'oAuth2',
            'openIDConnect',
            'webhookSecret',
        ] as $name) {
            if (isset($properties[$name]) && '' !== $properties[$name]) {
                $properties[$name] = '***';
            }
        }
        if (isset($properties['headers']) && is_array($properties['headers'])) {
            $properties['headers'] = self::maskedValues($properties['headers']);
        }
        $options = $properties['options'] ?? null;
        if (is_object($options)) {
            $options = clone $options;
            if (
                isset($options->extraHeaders)
                && is_array($options->extraHeaders)
            ) {
                $options->extraHeaders = self::maskedValues($options->extraHeaders);
            }
            if (
                isset($options->extraQueryParams)
                && is_array($options->extraQueryParams)
            ) {
                $options->extraQueryParams = self::maskedValues($options->extraQueryParams);
            }
            $properties['options'] = $options;
        }
        if (isset($properties['baseUrl'])) {
            $properties['baseUrl'] = RequestLog::url($properties['baseUrl']);
        }

        return $properties;
    }

    /**
     * Header or query values replaced with `***`, a `null` (which removes a header) kept as it is.
     *
     * @param array<string,mixed> $values
     *
     * @return array<string,mixed>
     */
    private static function maskedValues(array $values): array
    {
        return array_map(static fn(mixed $value): mixed => null === $value
            ? null
            : '***', $values);
    }

    /**
     * @internal
     *
     * The security schemes a request sends credentials for: those of the first requirement in
     * `$security` (see `BaseClient::request()`) whose credentials are all set, or of one whose
     * credential the request already carries in `$headers`, `$query` or the client's own headers. A
     * request none satisfies goes without credentials when authentication is optional for it, and is
     * refused otherwise.
     *
     * @param list<list<string>>|null $security
     * @param array<string,mixed> $headers
     * @param array<string,mixed> $query
     *
     * @return list<string>
     *
     * @throws \InvalidArgumentException when the request requires a credential the client lacks
     */
    protected function authSchemesFor(
        ?array $security,
        array $headers,
        array $query,
    ): array {
        $credentials = [
            'bearerAuth' => $this->bearerAuthScheme(),
            'basicAuth' => $this->basicAuth(),
            'apiKeyHeader' => $this->apiKeyHeaderScheme(),
            'apiKeyQuery' => $this->apiKeyQueryScheme(),
            'apiKeyCookie' => $this->apiKeyCookieScheme(),
            'oAuth2' => $this->oAuth2Scheme(),
            'openIdConnect' => $this->openIDConnectScheme(),
        ];
        $requirements = $security ?? [
            ['bearerAuth'],
            ['basicAuth'],
            ['apiKeyQuery'],
            ['apiKeyHeader'],
            ['apiKeyCookie'],
            ['oAuth2'],
            ['openIdConnect'],
            [],
        ];

        $configured = array_keys(array_filter($credentials));
        foreach ($requirements as $requirement) {
            if (
                [] !== $requirement
                && [] === array_diff($requirement, $configured)
            ) {
                return $requirement;
            }
        }

        $credentialLocations = [
            'bearerAuth' => 'header:authorization',
            'basicAuth' => 'header:authorization',
            'apiKeyHeader' => 'header:x-api-key',
            'apiKeyQuery' => 'query:api_key',
            'apiKeyCookie' => 'cookie:api_key',
            'oAuth2' => 'header:authorization',
            'openIdConnect' => 'header:authorization',
        ];
        $carried = [
            ...array_map(
                static fn(int|string $name): string => 'header:'
                . strtolower((string) $name),
                array_keys([...$this->headers, ...$headers]),
            ),
            ...array_map(
                static fn(int|string $name): string => 'query:' . $name,
                array_keys($query),
            ),
            ...array_map(
                static fn(int|string $name): string => 'cookie:' . $name,
                array_keys([
                    ...self::cookiePairs($this->headers),
                    ...self::cookiePairs($headers),
                ]),
            ),
        ];
        foreach ($requirements as $requirement) {
            $uncarried = array_filter(
                array_diff($requirement, $configured),
                static fn(string $scheme): bool => !in_array(
                    $credentialLocations[$scheme] ?? null,
                    $carried,
                    true,
                ),
            );
            if ([] !== $requirement && [] === $uncarried) {
                return $requirement;
            }
        }

        if ([] === $requirements || in_array([], $requirements, true)) {
            return [];
        }

        throw new \InvalidArgumentException(self::missingAuthMessage(
            $requirements,
        ));
    }

    /**
     * @param list<list<string>> $requirements
     */
    protected static function missingAuthMessage(array $requirements): string
    {
        $options = [
            'bearerAuth' => '`bearerAuth` (or the BEARER_AUTH environment variable)',
            'basicAuth' => '`basicAuthUsername` (or the BASIC_AUTH_USERNAME environment variable) and `basicAuthPassword` (or the BASIC_AUTH_PASSWORD environment variable)',
            'apiKeyHeader' => '`apiKeyHeader` (or the API_KEY_HEADER environment variable)',
            'apiKeyQuery' => '`apiKeyQuery` (or the API_KEY_QUERY environment variable)',
            'apiKeyCookie' => '`apiKeyCookie` (or the API_KEY_COOKIE environment variable)',
            'oAuth2' => '`oAuth2`',
            'openIdConnect' => '`openIDConnect`',
        ];
        $alternatives = [];
        foreach ($requirements as $requirement) {
            foreach ($requirements as $other) {
                if (
                    count($other) < count($requirement)
                    && [] === array_diff($other, $requirement)
                ) {
                    continue 2;
                }
            }
            $alternatives[] = implode(' and ', array_map(
                static fn(string $scheme): string => (
                    $options[$scheme] ?? $scheme
                ),
                $requirement,
            ));
        }

        $opening = 'Could not resolve authentication method for this request.';

        return 1 === count($alternatives)
            ? "{$opening} Expected {$alternatives[0]} to be set."
            : "{$opening} Expected one of these to be set: "
            . implode('; ', $alternatives)
            . '.';
    }

    /**
     * @param list<string> $schemes
     *
     * @return array<string,string>
     */
    protected function authHeaders(array $schemes): array
    {
        $credentials = [
            'bearerAuth' => $this->bearerAuthScheme(),
            'basicAuth' => $this->basicAuth(),
            'apiKeyHeader' => $this->apiKeyHeaderScheme(),
            'oAuth2' => $this->oAuth2Scheme(),
            'openIdConnect' => $this->openIDConnectScheme(),
        ];

        return array_merge(...array_values(array_intersect_key(
            $credentials,
            array_flip($schemes),
        )));
    }

    /**
     * @param list<string> $schemes
     *
     * @return array<string,string>
     */
    protected function authQuery(array $schemes): array
    {
        $credentials = ['apiKeyQuery' => $this->apiKeyQueryScheme()];

        return array_merge(...array_values(array_intersect_key(
            $credentials,
            array_flip($schemes),
        )));
    }

    /**
     * @param list<string> $schemes
     *
     * @return array<string,string>
     */
    protected function authCookies(array $schemes): array
    {
        $credentials = ['apiKeyCookie' => $this->apiKeyCookieScheme()];

        return array_merge(...array_values(array_intersect_key(
            $credentials,
            array_flip($schemes),
        )));
    }

    /** @return array<string,string> */
    protected function bearerAuthScheme(): array
    {
        return (
            $this->bearerAuth
                ? ['Authorization' => "Bearer {$this->bearerAuth}"]
                : []
        );
    }

    /** @return array<string,string> */
    protected function basicAuth(): array
    {
        if (!$this->basicAuthUsername && !$this->basicAuthPassword) {
            return [];
        }

        $base64_credentials = base64_encode(
            "{$this->basicAuthUsername}:{$this->basicAuthPassword}",
        );

        return ['Authorization' => "Basic {$base64_credentials}"];
    }

    /** @return array<string,string> */
    protected function apiKeyHeaderScheme(): array
    {
        return $this->apiKeyHeader ? ['X-API-Key' => $this->apiKeyHeader] : [];
    }

    /** @return array<string,string> */
    protected function apiKeyQueryScheme(): array
    {
        return $this->apiKeyQuery ? ['api_key' => $this->apiKeyQuery] : [];
    }

    /** @return array<string,string> */
    protected function apiKeyCookieScheme(): array
    {
        return $this->apiKeyCookie ? ['api_key' => $this->apiKeyCookie] : [];
    }

    /** @return array<string,string> */
    protected function oAuth2Scheme(): array
    {
        return (
            $this->oAuth2 ? ['Authorization' => "Bearer {$this->oAuth2}"] : []
        );
    }

    /** @return array<string,string> */
    protected function openIDConnectScheme(): array
    {
        return (
            $this->openIDConnect
                ? ['Authorization' => "Bearer {$this->openIDConnect}"]
                : []
        );
    }

    /**
     * @param array<string,mixed> $headers
     * @param list<string> $schemes
     *
     * @return array<string,mixed>
     */
    protected function withAuthCookies(array $headers, array $schemes): array
    {
        $cookies = self::cookiePairs($this->headers);
        foreach ($this->authCookies($schemes) as $name => $value) {
            $cookies[$name] = $value;
        }
        foreach (self::cookiePairs($headers) as $name => $value) {
            $cookies[$name] = $value;
        }
        foreach (array_keys($headers) as $name) {
            if (0 === strcasecmp($name, 'Cookie')) {
                unset($headers[$name]);
            }
        }

        if ([] === $cookies) {
            return $headers;
        }

        $pairs = [];
        foreach ($cookies as $name => $value) {
            $pairs[] = "{$name}={$value}";
        }
        $headers['Cookie'] = implode('; ', $pairs);

        return $headers;
    }

    /**
     * @param array<string,mixed> $headers
     *
     * @return array<string,string>
     */
    protected static function cookiePairs(array $headers): array
    {
        $cookies = [];
        foreach ($headers as $name => $value) {
            if (0 !== strcasecmp($name, 'Cookie')) {
                continue;
            }

            foreach (is_array($value) ? $value : [$value] as $line) {
                foreach (explode(';', (string) $line) as $pair) {
                    $parts = explode('=', trim($pair), 2);
                    if ('' !== $parts[0]) {
                        $cookies[$parts[0]] = $parts[1] ?? '';
                    }
                }
            }
        }

        return $cookies;
    }

    /**
     * @internal
     *
     * @return list<string>
     */
    protected function credentialHeaders(): array
    {
        return ['Authorization', 'X-API-Key'];
    }

    /**
     * @internal
     *
     * @return list<string>
     */
    protected function credentialQueryKeys(): array
    {
        return ['api_key'];
    }

    /**
     * @internal
     *
     * @param list<list<string>>|null $security
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param RequestOptions|array<string,mixed>|null $opts
     *
     * @return array{array<string,mixed>, array<string,mixed>}
     */
    protected function authorizeRequest(
        ?array $security,
        string|array $path,
        array $query,
        array $headers,
        RequestOptions|array|null $opts,
    ): array {
        $options = RequestOptions::parse($this->options, $opts);
        $schemes = $this->authSchemesFor(
            $security,
            headers: [...$headers, ...($options->extraHeaders ?? [])],
            query: [
                ...$query,
                ...self::linkQuery($path),
                ...($options->extraQueryParams ?? []),
            ],
        );

        return [
            [
                ...array_diff_key(
                    $this->authQuery($schemes),
                    self::linkQuery($path),
                ),
                ...$query,
            ],
            $this->withAuthCookies([
                ...$this->authHeaders($schemes),
                ...$headers,
            ], schemes: $schemes),
        ];
    }

    /**
     * @param string|list<mixed> $path
     *
     * @return array<string,true>
     */
    protected static function linkQuery(string|array $path): array
    {
        if (!is_string($path)) {
            return [];
        }

        $keys = [];
        foreach (explode(
            '&',
            (string) parse_url($path, PHP_URL_QUERY),
        ) as $pair) {
            $key = urldecode(explode('=', $pair, 2)[0]);
            if ('' !== $key) {
                $keys[$key] = true;
            }
        }

        return $keys;
    }
}
