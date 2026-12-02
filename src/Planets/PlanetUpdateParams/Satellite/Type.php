<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Planets\PlanetUpdateParams\Satellite;

enum Type: string
{
    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
