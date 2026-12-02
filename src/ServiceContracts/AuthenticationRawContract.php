<?php

declare(strict_types=1);

namespace ScalarGalaxyNode\ServiceContracts;

use ScalarGalaxyNode\Authentication\AuthenticationCreateTokenParams;
use ScalarGalaxyNode\Authentication\AuthenticationCreateUserParams;
use ScalarGalaxyNode\Authentication\AuthenticationNewTokenResponse;
use ScalarGalaxyNode\Authentication\User;
use ScalarGalaxyNode\Core\Contracts\BaseResponse;
use ScalarGalaxyNode\Core\Exceptions\APIException;
use ScalarGalaxyNode\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ScalarGalaxyNode\RequestOptions
 */
interface AuthenticationRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|AuthenticationCreateTokenParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<AuthenticationNewTokenResponse>
     *
     * @throws APIException
     */
    public function createToken(
        array|AuthenticationCreateTokenParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|AuthenticationCreateUserParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<User>
     *
     * @throws APIException
     */
    public function createUser(
        array|AuthenticationCreateUserParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<User>
     *
     * @throws APIException
     */
    public function listMe(RequestOptions|array|null $requestOptions = null): BaseResponse;
}
