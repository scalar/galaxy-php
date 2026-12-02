<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Core\Conversion;

use ScalarGalaxyNode\Core\Conversion\Concerns\ArrayOf;
use ScalarGalaxyNode\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class MapOf implements Converter
{
    use ArrayOf;
}
