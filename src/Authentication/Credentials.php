<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Authentication;

use ScalarGalaxyNode\Core\Attributes\Required;
use ScalarGalaxyNode\Core\Concerns\SdkModel;
use ScalarGalaxyNode\Core\Contracts\BaseModel;

/**
 * Credentials to authenticate a user.
 *
 * @phpstan-type CredentialsShape = array{email: string}
 */
final class Credentials implements BaseModel
{
    /** @use SdkModel<CredentialsShape> */
    use SdkModel;

    #[Required]
    public string $email;

    /**
     * `new Credentials()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Credentials::with(email: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Credentials)->withEmail(...)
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
     */
    public static function with(string $email): self
    {
        $self = new self();

        $self['email'] = $email;

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }
}
