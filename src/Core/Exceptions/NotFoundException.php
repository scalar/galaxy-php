<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class NotFoundException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Not Found Exception';
}
