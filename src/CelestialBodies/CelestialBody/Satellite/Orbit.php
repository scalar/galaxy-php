<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\CelestialBodies\CelestialBody\Satellite;

use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;
use ScalarGalaxyNode\Planets\Planet;

/**
 * @phpstan-type OrbitShape = array{
 *   distance?: float|null, orbitalPeriod?: float|null, planet?: Planet|null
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
    public ?Planet $planet;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?float $distance = null,
        ?float $orbitalPeriod = null,
        ?Planet $planet = null,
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
     */
    public function withPlanet(Planet $planet): self
    {
        $self = clone $this;
        $self['planet'] = $planet;

        return $self;
    }
}
