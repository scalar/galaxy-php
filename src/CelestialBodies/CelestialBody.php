<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\CelestialBodies;

use ScalarGalaxyNode\CelestialBodies\CelestialBody\Satellite;
use ScalarGalaxyNode\Core\Concerns\SdkUnion;
use ScalarGalaxyNode\Core\Conversion\Contracts\Converter;
use ScalarGalaxyNode\Core\Conversion\Contracts\ConverterSource;
use ScalarGalaxyNode\Planets\Planet;

/**
 * A celestial body which can be either a planet or a satellite.
 *
 * @phpstan-import-type PlanetShape from \ScalarGalaxyNode\Planets\Planet
 * @phpstan-import-type SatelliteShape from \ScalarGalaxyNode\CelestialBodies\CelestialBody\Satellite
 *
 * @phpstan-type CelestialBodyVariants = Planet|Satellite
 * @phpstan-type CelestialBodyShape = CelestialBodyVariants|PlanetShape|SatelliteShape
 */
final class CelestialBody implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['terrestrial' => Planet::class, 'moon' => Satellite::class];
    }
}
