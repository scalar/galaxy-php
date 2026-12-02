<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Satellite;

enum Type: string
{
    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
