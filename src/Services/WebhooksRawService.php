<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Services;

use ScalarGalaxyNode\Client;
use ScalarGalaxyNode\ServiceContracts\WebhooksRawContract;

final class WebhooksRawService implements WebhooksRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}
}
