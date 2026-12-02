<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Webhooks;

use ScalarGalaxyNode\Authentication\User;
use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Attributes\Required;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;
use ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent\Atmosphere;
use ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent\PhysicalProperties;
use ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent\Type;

/**
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent\Atmosphere
 * @phpstan-import-type UserShape from \ScalarGalaxyNode\Authentication\User
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\Webhooks\NewPlanetWebhookEvent\PhysicalProperties
 *
 * @phpstan-type NewPlanetWebhookEventShape = array{
 *   id: int,
 *   name: string,
 *   atmosphere?: list<Atmosphere|AtmosphereShape>|null,
 *   creator?: null|User|UserShape,
 *   description?: string|null,
 *   discoveredAt?: \DateTimeInterface|null,
 *   failureCallbackURL?: string|null,
 *   habitabilityIndex?: float|null,
 *   image?: string|null,
 *   lastUpdated?: \DateTimeInterface|null,
 *   physicalProperties?: null|PhysicalProperties|PhysicalPropertiesShape,
 *   satellites?: list<mixed>|null,
 *   successCallbackURL?: string|null,
 *   tags?: list<string>|null,
 *   type?: null|Type|value-of<Type>,
 * }
 */
final class NewPlanetWebhookEvent implements BaseModel
{
    /** @use SdkModel<NewPlanetWebhookEventShape> */
    use SdkModel;

    #[Required]
    public int $id;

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
    public ?User $creator;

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
    public ?\DateTimeInterface $lastUpdated;

    #[Optional]
    public ?PhysicalProperties $physicalProperties;

    /** @var list<mixed>|null $satellites */
    #[Optional(list: 'mixed')]
    public ?array $satellites;

    /**
     * URL which gets invoked upon a successful operation.
     */
    #[Optional('successCallbackUrl')]
    public ?string $successCallbackURL;

    /** @var list<string>|null $tags */
    #[Optional(list: 'string')]
    public ?array $tags;

    /** @var value-of<Type>|null $type */
    #[Optional(enum: Type::class)]
    public ?string $type;

    /**
     * `new NewPlanetWebhookEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * NewPlanetWebhookEvent::with(id: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new NewPlanetWebhookEvent)->withID(...)->withName(...)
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
     * @param User|UserShape|null $creator
     * @param PhysicalProperties|PhysicalPropertiesShape|null $physicalProperties
     * @param list<mixed>|null $satellites
     * @param list<string>|null $tags
     * @param Type|value-of<Type>|null $type
     */
    public static function with(
        int $id,
        string $name,
        ?array $atmosphere = null,
        User|array|null $creator = null,
        ?string $description = null,
        ?\DateTimeInterface $discoveredAt = null,
        ?string $failureCallbackURL = null,
        ?float $habitabilityIndex = null,
        ?string $image = null,
        ?\DateTimeInterface $lastUpdated = null,
        PhysicalProperties|array|null $physicalProperties = null,
        ?array $satellites = null,
        ?string $successCallbackURL = null,
        ?array $tags = null,
        Type|string|null $type = null,
    ): self {
        $self = new self();

        $self['id'] = $id;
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
        null !== $lastUpdated && ($self['lastUpdated'] = $lastUpdated);
        null !== $physicalProperties && ($self['physicalProperties'] =
            $physicalProperties);
        null !== $satellites && ($self['satellites'] = $satellites);
        null !== $successCallbackURL && ($self['successCallbackURL'] =
            $successCallbackURL);
        null !== $tags && ($self['tags'] = $tags);
        null !== $type && ($self['type'] = $type);

        return $self;
    }

    public function withID(int $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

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
     * @param User|UserShape $creator
     */
    public function withCreator(User|array $creator): self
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

    public function withLastUpdated(\DateTimeInterface $lastUpdated): self
    {
        $self = clone $this;
        $self['lastUpdated'] = $lastUpdated;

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
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
