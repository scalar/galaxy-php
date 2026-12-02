<?php

namespace ScalarGalaxyNode\Core\Exceptions;

class PermissionDeniedException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarGalaxyNode Permission Denied Exception';
}
