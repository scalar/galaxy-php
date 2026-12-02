<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Services;

use ScalarGalaxyNode\Authentication\UserParam;
use ScalarGalaxyNode\CelestialBodies\CelestialBody;
use ScalarGalaxyNode\CelestialBodies\CelestialBody\Satellite;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Atmosphere;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Orbit;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Type;
use ScalarGalaxyNode\Client;
use ScalarGalaxyNode\Core\Contracts\BaseResponse;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\Planets\Planet;
use ScalarGalaxyNode\RequestOptions;
use ScalarGalaxyNode\ServiceContracts\CelestialBodiesRawContract;

/**
 * Celestial bodies are the planets and satellites in the Scalar Galaxy.
 *
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarGalaxyNode\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\PhysicalProperties
 * @phpstan-import-type OrbitShape from \ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams\Orbit
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
final class CelestialBodiesRawService implements CelestialBodiesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}

    /**
     * @api
     *
     * Stars, moons, comets, the occasional rogue asteroid — if it glows or drifts through the void, you can add it here.
     *
     * @param array{
     *   name: string,
     *   atmosphere?: list<Atmosphere|AtmosphereShape>,
     *   creator?: UserParam|UserParamShape,
     *   description?: string|null,
     *   discoveredAt?: \DateTimeInterface,
     *   failureCallbackURL?: string,
     *   habitabilityIndex?: float,
     *   image?: string|null,
     *   physicalProperties?: PhysicalProperties|PhysicalPropertiesShape,
     *   satellites?: list<mixed>,
     *   successCallbackURL?: string,
     *   tags?: list<string>,
     *   type?: Type|value-of<Type>,
     *   diameter?: float,
     *   orbit?: Orbit|OrbitShape,
     * }|CelestialBodyCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet|Satellite>
     *
     * @throws APIException
     */
    public function create(
        array|CelestialBodyCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CelestialBodyCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'celestial-bodies',
            body: (object) $parsed,
            options: $options,
            convert: CelestialBody::class,
        );
    }
}
