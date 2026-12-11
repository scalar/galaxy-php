---
name: scalar-galaxy-php-sdk
description: "PHP SDK for Scalar Galaxy API. Use when writing PHP code that calls Scalar Galaxy API with the scalar/galaxy-php package: installing it, constructing and authenticating the client, and calling API operations."
---

# Scalar Galaxy PHP SDK

Generated PHP client for Scalar Galaxy API, published as `scalar/galaxy-php`. Use the generated client instead of hand-writing HTTP requests.

## Install

```sh
composer require scalar/galaxy-php
```

## Client setup and authentication

```php
<?php

use ScalarGalaxyNode\Client;

$client = new Client(bearerAuth: getenv('BEARER_AUTH') ?: null);
```

Provide credentials using the options below. Environment variables are read automatically when the target runtime supports them:

- `bearerAuth` (env: `BEARER_AUTH`) — JWT Bearer token authentication
- `basicAuthUsername` (env: `BASIC_AUTH_USERNAME`) — Credential sent with the requests whose operation's security accepts it.
- `basicAuthPassword` (env: `BASIC_AUTH_PASSWORD`) — Credential sent with the requests whose operation's security accepts it.
- `apiKeyHeader` (env: `API_KEY_HEADER`) — API key request header
- `apiKeyQuery` (env: `API_KEY_QUERY`) — API key query parameter
- `apiKeyCookie` (env: `API_KEY_COOKIE`) — API key browser cookie
- `oAuth2` — OAuth 2.0 authentication
- `openIDConnect` — OpenID Connect Authentication

## Calling operations

```php
<?php

use ScalarGalaxyNode\Client;

$client = new Client(bearerAuth: getenv('BEARER_AUTH') ?: null);

$response = $client->planets->list(limit: 10, offset: 0);

var_dump($response);
```

Method names, parameter shapes, and response types are generated from the API description — do not guess them. Look up the exact call signature in [api.md](../../../api.md) before writing a call.

## Error handling

Non-success responses throw generated API errors. Error objects expose status, headers, response body, and request metadata where the target runtime supports it.

## Requirements

- PHP ^8.2

## Reference files

- [README.md](../../../README.md) — full feature tour: client options, request options, retries and timeouts, undocumented requests, logging.
- [api.md](../../../api.md) — complete catalogue of every operation with request and response types.
