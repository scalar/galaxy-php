<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\ServiceContracts;

use ScalarGalaxyNode\Authentication\UserParam;
use ScalarGalaxyNode\CelestialBodies\CelestialBody\Satellite;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\Planets\Planet;
use ScalarGalaxyNode\RequestOptions;

/**
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarGalaxyNode\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type OrbitShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Orbit
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
interface CelestialBodiesContract
{
    /**
     * @api
     *
     * @param list<Atmosphere|AtmosphereShape> $atmosphere Atmospheric composition
     * @param UserParam|UserParamShape $creator A user
     * @param string $failureCallbackURL URL which gets invoked upon a failed operation
     * @param float $habitabilityIndex A score from 0 to 1 indicating potential habitability
     * @param PhysicalProperties|PhysicalPropertiesShape $physicalProperties
     * @param list<mixed> $satellites
     * @param string $successCallbackURL URL which gets invoked upon a successful operation
     * @param list<string> $tags
     * @param Type|value-of<Type> $type one of `terrestrial`, `gas_giant`, `ice_giant`, `dwarf`, `super_earth`, `moon`, `asteroid` or `comet`
     * @param float $diameter Diameter in kilometers
     * @param Orbit|OrbitShape $orbit
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        ?array $atmosphere = null,
        UserParam|array|null $creator = null,
        ?string $description = null,
        ?\DateTimeInterface $discoveredAt = null,
        ?string $failureCallbackURL = null,
        ?float $habitabilityIndex = null,
        ?string $image = null,
        PhysicalProperties|array|null $physicalProperties = null,
        ?array $satellites = null,
        ?string $successCallbackURL = null,
        ?array $tags = null,
        Type|string|null $type = null,
        ?float $diameter = null,
        Orbit|array|null $orbit = null,
        RequestOptions|array|null $requestOptions = null,
    ): Planet|Satellite;
}
