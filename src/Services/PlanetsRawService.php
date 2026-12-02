<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\Services;

use ScalarGalaxyNode\Authentication\UserParam;
use ScalarGalaxyNode\Client;
use ScalarGalaxyNode\Core\Contracts\BaseResponse;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\Core\FileParam;
use ScalarGalaxyNode\Planets\Planet;
use ScalarGalaxyNode\Planets\PlanetCreateParams;
use ScalarGalaxyNode\Planets\PlanetCreateParams\Atmosphere;
use ScalarGalaxyNode\Planets\PlanetCreateParams\PhysicalProperties;
use ScalarGalaxyNode\Planets\PlanetCreateParams\Type;
use ScalarGalaxyNode\Planets\PlanetListParams;
use ScalarGalaxyNode\Planets\PlanetListResponse;
use ScalarGalaxyNode\Planets\PlanetUpdateParams;
use ScalarGalaxyNode\Planets\PlanetUploadImageParams;
use ScalarGalaxyNode\Planets\PlanetUploadImageResponse;
use ScalarGalaxyNode\RequestOptions;
use ScalarGalaxyNode\ServiceContracts\PlanetsRawContract;

/**
 * Everything about planets.
 *
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\Planets\PlanetCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarGalaxyNode\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\Planets\PlanetCreateParams\PhysicalProperties
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\Planets\PlanetUpdateParams\Atmosphere as AtmosphereShape1
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\Planets\PlanetUpdateParams\PhysicalProperties as PhysicalPropertiesShape1
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
final class PlanetsRawService implements PlanetsRawContract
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
     * Time to play god and create a new planet. What do you think? Ah, don't think too much. What could go wrong anyway?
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
     * }|PlanetCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Planet>
     *
     * @throws APIException
     */
    public function create(
        array|PlanetCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PlanetCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'planets',
            body: (object) $parsed,
            options: $options,
            convert: Planet::class,
        );
    }

    /**
     * @api
     *
     * You'll better learn a little bit more about the planets. It might come in handy once space travel is available for everyone.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['planets/%1$s', $planetID],
            options: $requestOptions,
            convert: Planet::class,
        );
    }

    /**
     * @api
     *
     * Sometimes you make mistakes, that's fine. No worries, you can update all planets.
     *
     * @param int $planetID The ID of the planet to get
     * @param array{
     *   name: string,
     *   atmosphere?: list<\ScalarGalaxyNode\Planets\PlanetUpdateParams\Atmosphere|AtmosphereShape1>,
     *   creator?: UserParam|UserParamShape,
     *   description?: string|null,
     *   discoveredAt?: \DateTimeInterface,
     *   failureCallbackURL?: string,
     *   habitabilityIndex?: float,
     *   image?: string|null,
     *   physicalProperties?: \ScalarGalaxyNode\Planets\PlanetUpdateParams\PhysicalProperties|PhysicalPropertiesShape1,
     *   satellites?: list<mixed>,
     *   successCallbackURL?: string,
     *   tags?: list<string>,
     *   type?: \ScalarGalaxyNode\Planets\PlanetUpdateParams\Type|value-of<\ScalarGalaxyNode\Planets\PlanetUpdateParams\Type>,
     * }|PlanetUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = PlanetUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['planets/%1$s', $planetID],
            body: (object) $parsed,
            options: $options,
            convert: Planet::class,
        );
    }

    /**
     * @api
     *
     * It's easy to say you know them all, but do you really? Retrieve all the planets and check whether you missed one.
     *
     * @param array{limit?: int, offset?: int}|PlanetListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PlanetListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|PlanetListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PlanetListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'planets',
            query: $parsed,
            options: $options,
            convert: PlanetListResponse::class,
        );
    }

    /**
     * @api
     *
     * This endpoint was used to delete planets. Unfortunately, that caused a lot of trouble for planets with life. So, this endpoint is now deprecated and should not be used anymore.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['planets/%1$s', $planetID],
            headers: ['Accept' => '*/*'],
            options: $requestOptions,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Got a crazy good photo of a planet? Share it with the world!
     *
     * @param int $planetID The ID of the planet to get
     * @param array{image?: string|FileParam}|PlanetUploadImageParams $params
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
    ): BaseResponse {
        [$parsed, $options] = PlanetUploadImageParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['planets/%1$s/image', $planetID],
            headers: ['Content-Type' => 'multipart/form-data'],
            body: (object) $parsed,
            options: $options,
            convert: PlanetUploadImageResponse::class,
        );
    }
}
