<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class UnprocessableEntityException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Unprocessable Entity Exception';
}
