<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class ConflictException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Conflict Exception';
}
