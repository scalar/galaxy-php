<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class ScalarGalaxyNodeException extends \Exception
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Error';

    public function __construct(
        string $message,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($this::DESC . PHP_EOL . $message, $code, $previous);
    }
}
