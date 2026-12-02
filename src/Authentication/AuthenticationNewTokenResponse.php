<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Authentication;

use ScalarGalaxyNode\Core\Attributes\Optional;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;

/**
 * @phpstan-type AuthenticationNewTokenResponseShape = array{token?: string|null}
 */
final class AuthenticationNewTokenResponse implements BaseModel
{
    /** @use SdkModel<AuthenticationNewTokenResponseShape> */
    use SdkModel;

    #[Optional]
    public ?string $token;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $token = null): self
    {
        $self = new self();

        null !== $token && ($self['token'] = $token);

        return $self;
    }

    public function withToken(string $token): self
    {
        $self = clone $this;
        $self['token'] = $token;

        return $self;
    }
}
