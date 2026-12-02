<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\ServiceContracts;

use ScalarGalaxyNode\Authentication\UserParam;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\Core\FileParam;
use ScalarGalaxyNode\Planets\Planet;
use ScalarGalaxyNode\Planets\PlanetCreateParams\Atmosphere;
use ScalarGalaxyNode\Planets\PlanetCreateParams\PhysicalProperties;
use ScalarGalaxyNode\Planets\PlanetCreateParams\Type;
use ScalarGalaxyNode\Planets\PlanetListResponse;
use ScalarGalaxyNode\Planets\PlanetUploadImageResponse;
use ScalarGalaxyNode\RequestOptions;

/**
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\Planets\PlanetCreateParams\Atmosphere
 * @phpstan-import-type UserParamShape from \ScalarGalaxyNode\Authentication\UserParam
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\Planets\PlanetCreateParams\PhysicalProperties
 * @phpstan-import-type AtmosphereShape from \ScalarGalaxyNode\Planets\PlanetUpdateParams\Atmosphere as AtmosphereShape1
 * @phpstan-import-type PhysicalPropertiesShape from \ScalarGalaxyNode\Planets\PlanetUpdateParams\PhysicalProperties as PhysicalPropertiesShape1
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
interface PlanetsContract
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
     * @param Type|value-of<Type> $type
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
        RequestOptions|array|null $requestOptions = null,
    ): Planet;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): Planet;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param list<\ScalarGalaxyNode\Planets\PlanetUpdateParams\Atmosphere|AtmosphereShape1> $atmosphere Atmospheric composition
     * @param UserParam|UserParamShape $creator A user
     * @param string $failureCallbackURL URL which gets invoked upon a failed operation
     * @param float $habitabilityIndex A score from 0 to 1 indicating potential habitability
     * @param \ScalarGalaxyNode\Planets\PlanetUpdateParams\PhysicalProperties|PhysicalPropertiesShape1 $physicalProperties
     * @param list<mixed> $satellites
     * @param string $successCallbackURL URL which gets invoked upon a successful operation
     * @param list<string> $tags
     * @param \ScalarGalaxyNode\Planets\PlanetUpdateParams\Type|value-of<\ScalarGalaxyNode\Planets\PlanetUpdateParams\Type> $type
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        int $planetID,
        string $name,
        ?array $atmosphere = null,
        UserParam|array|null $creator = null,
        ?string $description = null,
        ?\DateTimeInterface $discoveredAt = null,
        ?string $failureCallbackURL = null,
        ?float $habitabilityIndex = null,
        ?string $image = null,
        \ScalarGalaxyNode\Planets\PlanetUpdateParams\PhysicalProperties|array|null $physicalProperties = null,
        ?array $satellites = null,
        ?string $successCallbackURL = null,
        ?array $tags = null,
        \ScalarGalaxyNode\Planets\PlanetUpdateParams\Type|string|null $type = null,
        RequestOptions|array|null $requestOptions = null,
    ): Planet;

    /**
     * @api
     *
     * @param int $limit The number of items to return
     * @param int $offset The number of items to skip before starting to collect the result set
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        int $limit = 10,
        int $offset = 0,
        RequestOptions|array|null $requestOptions = null,
    ): PlanetListResponse;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        int $planetID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param int $planetID The ID of the planet to get
     * @param string|FileParam $image The image file to upload
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function uploadImage(
        int $planetID,
        string|FileParam|null $image = null,
        RequestOptions|array|null $requestOptions = null,
    ): PlanetUploadImageResponse;
}
