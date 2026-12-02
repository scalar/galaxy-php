<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class RateLimitException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Rate Limit Exception';
}
