<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\CelestialBodies;

use ScalarGalaxyNode\Authentication\UserParam;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Satellite;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Attributes\Required;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Concerns\SdkParams;
use ScalarGalaxyNode\Core\Contracts\BaseModel;

/**
 * Stars, moons, comets, the occasional rogue asteroid — if it glows or drifts through the void, you can add it here.
 *
 * @see ScalarGalaxyNode\Services\CelestialBodiesService::create()
 *
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarGalaxyNode\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type OrbitShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Orbit
 *
 * @phpstan-type CelestialBodyCreateParamsShape = array{
 *   name: string,
 *   atmosphere?: list<Atmosphere|AtmosphereShape>|null,
 *   creator?: null|UserParam|UserParamShape,
 *   description?: string|null,
 *   discoveredAt?: \DateTimeInterface|null,
 *   failureCallbackURL?: string|null,
 *   habitabilityIndex?: float|null,
 *   image?: string|null,
 *   physicalProperties?: null|PhysicalProperties|PhysicalPropertiesShape,
 *   satellites?: list<mixed>|null,
 *   successCallbackURL?: string|null,
 *   tags?: list<string>|null,
 *   type?: null|Type|value-of<Type>,
 *   diameter?: float|null,
 *   orbit?: null|Orbit|OrbitShape,
 * }
 */
final class CelestialBodyCreateParams implements BaseModel
{
    /** @use SdkModel<CelestialBodyCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $name;

    /**
     * Atmospheric composition.
     *
     * @var list<Atmosphere>|null $atmosphere
     */
    #[Optional(list: Atmosphere::class)]
    public ?array $atmosphere;

    /**
     * A user.
     */
    #[Optional]
    public ?UserParam $creator;

    #[Optional(nullable: true)]
    public ?string $description;

    #[Optional]
    public ?\DateTimeInterface $discoveredAt;

    /**
     * URL which gets invoked upon a failed operation.
     */
    #[Optional('failureCallbackUrl')]
    public ?string $failureCallbackURL;

    /**
     * A score from 0 to 1 indicating potential habitability.
     */
    #[Optional]
    public ?float $habitabilityIndex;

    #[Optional(nullable: true)]
    public ?string $image;

    #[Optional]
    public ?PhysicalProperties $physicalProperties;

    /** @var list<mixed>|null $satellites */
    #[Optional(list: Satellite::class)]
    public ?array $satellites;

    /**
     * URL which gets invoked upon a successful operation.
     */
    #[Optional('successCallbackUrl')]
    public ?string $successCallbackURL;

    /** @var list<string>|null $tags */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * One of `terrestrial`, `gas_giant`, `ice_giant`, `dwarf`, `super_earth`, `moon`, `asteroid` or `comet`.
     *
     * @var value-of<Type>|null $type
     */
    #[Optional(enum: Type::class)]
    public ?string $type;

    /**
     * Diameter in kilometers.
     */
    #[Optional]
    public ?float $diameter;

    #[Optional]
    public ?Orbit $orbit;

    /**
     * `new CelestialBodyCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CelestialBodyCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CelestialBodyCreateParams)->withName(...)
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
     * @param list<Atmosphere|AtmosphereShape>|null $atmosphere
     * @param UserParam|UserParamShape|null $creator
     * @param PhysicalProperties|PhysicalPropertiesShape|null $physicalProperties
     * @param list<mixed>|null $satellites
     * @param list<string>|null $tags
     * @param Type|value-of<Type>|null $type
     * @param Orbit|OrbitShape|null $orbit
     */
    public static function with(
        string $name,
        ?array $atmosphere = null,
        UserParam|array|null $creator = null,
        ?string $description = null,
        ?\DateTimeInterface $discoveredAt = null,
        ?string $failureCallbackURL = null,
        ?float $habitabilityIndex = null,
        ?string $image = null,
        PhysicalProperties|array|null $physicalProperties = null,
        ?array $satellites = null,
        ?string $successCallbackURL = null,
        ?array $tags = null,
        Type|string|null $type = null,
        ?float $diameter = null,
        Orbit|array|null $orbit = null,
    ): self {
        $self = new self();

        $self['name'] = $name;

        null !== $atmosphere && ($self['atmosphere'] = $atmosphere);
        null !== $creator && ($self['creator'] = $creator);
        null !== $description && ($self['description'] = $description);
        null !== $discoveredAt && ($self['discoveredAt'] = $discoveredAt);
        null !== $failureCallbackURL && ($self['failureCallbackURL'] =
            $failureCallbackURL);
        null !== $habitabilityIndex && ($self['habitabilityIndex'] =
            $habitabilityIndex);
        null !== $image && ($self['image'] = $image);
        null !== $physicalProperties && ($self['physicalProperties'] =
            $physicalProperties);
        null !== $satellites && ($self['satellites'] = $satellites);
        null !== $successCallbackURL && ($self['successCallbackURL'] =
            $successCallbackURL);
        null !== $tags && ($self['tags'] = $tags);
        null !== $type && ($self['type'] = $type);
        null !== $diameter && ($self['diameter'] = $diameter);
        null !== $orbit && ($self['orbit'] = $orbit);

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Atmospheric composition.
     *
     * @param list<Atmosphere|AtmosphereShape> $atmosphere
     */
    public function withAtmosphere(array $atmosphere): self
    {
        $self = clone $this;
        $self['atmosphere'] = $atmosphere;

        return $self;
    }

    /**
     * A user.
     *
     * @param UserParam|UserParamShape $creator
     */
    public function withCreator(UserParam|array $creator): self
    {
        $self = clone $this;
        $self['creator'] = $creator;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withDiscoveredAt(\DateTimeInterface $discoveredAt): self
    {
        $self = clone $this;
        $self['discoveredAt'] = $discoveredAt;

        return $self;
    }

    /**
     * URL which gets invoked upon a failed operation.
     */
    public function withFailureCallbackURL(string $failureCallbackURL): self
    {
        $self = clone $this;
        $self['failureCallbackURL'] = $failureCallbackURL;

        return $self;
    }

    /**
     * A score from 0 to 1 indicating potential habitability.
     */
    public function withHabitabilityIndex(float $habitabilityIndex): self
    {
        $self = clone $this;
        $self['habitabilityIndex'] = $habitabilityIndex;

        return $self;
    }

    public function withImage(?string $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * @param PhysicalProperties|PhysicalPropertiesShape $physicalProperties
     */
    public function withPhysicalProperties(PhysicalProperties|array $physicalProperties): self
    {
        $self = clone $this;
        $self['physicalProperties'] = $physicalProperties;

        return $self;
    }

    /**
     * @param list<mixed> $satellites
     */
    public function withSatellites(array $satellites): self
    {
        $self = clone $this;
        $self['satellites'] = $satellites;

        return $self;
    }

    /**
     * URL which gets invoked upon a successful operation.
     */
    public function withSuccessCallbackURL(string $successCallbackURL): self
    {
        $self = clone $this;
        $self['successCallbackURL'] = $successCallbackURL;

        return $self;
    }

    /**
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * One of `terrestrial`, `gas_giant`, `ice_giant`, `dwarf`, `super_earth`, `moon`, `asteroid` or `comet`.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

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
}
