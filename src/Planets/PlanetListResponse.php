<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Planets;

use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;
use ScalarGalaxyNode\Planets\PlanetListResponse\Meta;

/**
 * @phpstan-import-type MetaShape from \ScalarGalaxyNode\Planets\PlanetListResponse\Meta
 *
 * @phpstan-type PlanetListResponseShape = array{
 *   data?: list<mixed>|null, meta?: null|Meta|MetaShape
 * }
 */
final class PlanetListResponse implements BaseModel
{
    /** @use SdkModel<PlanetListResponseShape> */
    use SdkModel;

    /** @var list<mixed>|null $data */
    #[Optional(list: Planet::class)]
    public ?array $data;

    #[Optional]
    public ?Meta $meta;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<mixed>|null $data
     * @param Meta|MetaShape|null $meta
     */
    public static function with(
        ?array $data = null,
        Meta|array|null $meta = null,
    ): self {
        $self = new self();

        null !== $data && ($self['data'] = $data);
        null !== $meta && ($self['meta'] = $meta);

        return $self;
    }

    /**
     * @param list<mixed> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param Meta|MetaShape $meta
     */
    public function withMeta(Meta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }
}
