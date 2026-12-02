<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class InternalServerException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Internal Server Exception';
}
