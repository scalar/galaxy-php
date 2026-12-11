<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams;

/**
 * One of `terrestrial`, `gas_giant`, `ice_giant`, `dwarf`, `super_earth`, `moon`, `asteroid` or `comet`.
 */
enum Type: string
{
    case TERRESTRIAL = 'terrestrial';

    case GAS_GIANT = 'gas_giant';

    case ICE_GIANT = 'ice_giant';

    case DWARF = 'dwarf';

    case SUPER_EARTH = 'super_earth';

    case MOON = 'moon';

    case ASTEROID = 'asteroid';

    case COMET = 'comet';
}
