<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class BadRequestException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Bad Request Exception';
}
