<?php

declare(strict_types=1);

namespace ScalarGalaxyNode;

/**
 * Named environments the client can be pointed at; see `Client::ENVIRONMENTS`.
 */
enum Environment: string
{
    case PRODUCTION = 'production';

    case VOID = 'void';
}
