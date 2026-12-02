<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Planets\PlanetCreateParams\Satellite;

enum Type: string
{
    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
