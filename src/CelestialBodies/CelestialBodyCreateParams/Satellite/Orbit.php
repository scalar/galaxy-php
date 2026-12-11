<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Satellite;

use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;
use ScalarGalaxyNode\Planets\PlanetParam;

/**
 * @phpstan-import-type PlanetParamShape from \ScalarGalaxyNode\Planets\PlanetParam
 *
 * @phpstan-type OrbitShape = array{
 *   distance?: float|null,
 *   orbitalPeriod?: float|null,
 *   planet?: null|PlanetParam|PlanetParamShape,
 * }
 */
final class Orbit implements BaseModel
{
    /** @use SdkModel<OrbitShape> */
    use SdkModel;

    /**
     * Average distance from the planet in kilometers.
     */
    #[Optional]
    public ?float $distance;

    /**
     * Orbital period in Earth days.
     */
    #[Optional]
    public ?float $orbitalPeriod;

    /**
     * A planet in the Scalar Galaxy.
     */
    #[Optional]
    public ?PlanetParam $planet;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param PlanetParam|PlanetParamShape|null $planet
     */
    public static function with(
        ?float $distance = null,
        ?float $orbitalPeriod = null,
        PlanetParam|array|null $planet = null,
    ): self {
        $self = new self();

        null !== $distance && ($self['distance'] = $distance);
        null !== $orbitalPeriod && ($self['orbitalPeriod'] = $orbitalPeriod);
        null !== $planet && ($self['planet'] = $planet);

        return $self;
    }

    /**
     * Average distance from the planet in kilometers.
     */
    public function withDistance(float $distance): self
    {
        $self = clone $this;
        $self['distance'] = $distance;

        return $self;
    }

    /**
     * Orbital period in Earth days.
     */
    public function withOrbitalPeriod(float $orbitalPeriod): self
    {
        $self = clone $this;
        $self['orbitalPeriod'] = $orbitalPeriod;

        return $self;
    }

    /**
     * A planet in the Scalar Galaxy.
     *
     * @param PlanetParam|PlanetParamShape $planet
     */
    public function withPlanet(PlanetParam|array $planet): self
    {
        $self = clone $this;
        $self['planet'] = $planet;

        return $self;
    }
}
