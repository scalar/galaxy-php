<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\ServiceContracts;

use ScalarGalaxyNode\CelestialBodies\CelestialBody\Satellite;
use ScalarGalaxyNode\CelestialBodies\CelestialBodyCreateParams;
use ScalarGalaxyNode\Core\Contracts\BaseResponse;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\Planets\Planet;
use ScalarGalaxyNode\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
interface CelestialBodiesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|CelestialBodyCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet|Satellite>
     *
     * @throws APIException
     */
    public function create(
        array|CelestialBodyCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
