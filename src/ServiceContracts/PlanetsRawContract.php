<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\ServiceContracts;

use ScalarGalaxyNode\Core\Contracts\BaseResponse;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\Planets\Planet;
use ScalarGalaxyNode\Planets\PlanetCreateParams;
use ScalarGalaxyNode\Planets\PlanetListParams;
use ScalarGalaxyNode\Planets\PlanetListResponse;
use ScalarGalaxyNode\Planets\PlanetUpdateParams;
use ScalarGalaxyNode\Planets\PlanetUploadImageParams;
use ScalarGalaxyNode\Planets\PlanetUploadImageResponse;
use ScalarGalaxyNode\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
interface PlanetsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|PlanetCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function create(
        array|PlanetCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function retrieve(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param array<string,mixed>|PlanetUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function update(
        int $planetID,
        array|PlanetUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|PlanetListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PlanetListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|PlanetListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param array<string,mixed>|PlanetUploadImageParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PlanetUploadImageResponse>
     *
     * @throws APIException
     */
    public function uploadImage(
        int $planetID,
        array|PlanetUploadImageParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
