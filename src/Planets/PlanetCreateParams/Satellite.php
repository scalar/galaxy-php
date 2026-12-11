<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Planets\PlanetCreateParams;

use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Attributes\Required;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;
use ScalarGalaxyNode\Planets\PlanetCreateParams\Satellite\Orbit;
use ScalarGalaxyNode\Planets\PlanetCreateParams\Satellite\Type;

/**
 * @phpstan-import-type OrbitShape from \ScalarGalaxyNode\Planets\PlanetCreateParams\Satellite\Orbit
 *
 * @phpstan-type SatelliteShape = array{
 *   name: string,
 *   description?: string|null,
 *   diameter?: float|null,
 *   orbit?: null|Orbit|OrbitShape,
 *   type?: null|Type|value-of<Type>,
 * }
 */
final class Satellite implements BaseModel
{
    /** @use SdkModel<SatelliteShape> */
    use SdkModel;

    #[Required]
    public string $name;

    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Diameter in kilometers.
     */
    #[Optional]
    public ?float $diameter;

    #[Optional]
    public ?Orbit $orbit;

    /** @var value-of<Type>|null $type */
    #[Optional(enum: Type::class)]
    public ?string $type;

    /**
     * `new Satellite()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Satellite::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Satellite)->withName(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Orbit|OrbitShape|null $orbit
     * @param Type|value-of<Type>|null $type
     */
    public static function with(
        string $name,
        ?string $description = null,
        ?float $diameter = null,
        Orbit|array|null $orbit = null,
        Type|string|null $type = null,
    ): self {
        $self = new self();

        $self['name'] = $name;

        null !== $description && ($self['description'] = $description);
        null !== $diameter && ($self['diameter'] = $diameter);
        null !== $orbit && ($self['orbit'] = $orbit);
        null !== $type && ($self['type'] = $type);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Diameter in kilometers.
     */
    public function withDiameter(float $diameter): self
    {
        $self = clone $this;
        $self['diameter'] = $diameter;

        return $self;
    }

    /**
     * @param Orbit|OrbitShape $orbit
     */
    public function withOrbit(Orbit|array $orbit): self
    {
        $self = clone $this;
        $self['orbit'] = $orbit;

        return $self;
    }

    /**
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
