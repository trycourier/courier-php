<?php

declare(strict_types=1);

namespace Courier\Services\Users;

use Courier\Client;
use Courier\Core\Exceptions\APIException;
use Courier\Core\Util;
use Courier\RequestOptions;
use Courier\ServiceContracts\Users\TenantsContract;
use Courier\Tenants\TenantAssociation;
use Courier\Users\Tenants\TenantListResponse;

/**
 * Associate a user with one or more tenants, and read or remove those associations.
 *
 * @phpstan-import-type TenantAssociationShape from \Courier\Tenants\TenantAssociation
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class TenantsService implements TenantsContract
{
    /**
     * @api
     */
    public TenantsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TenantsRawService($client);
    }

    /**
     * @api
     *
     * Returns the tenants a user belongs to, with cursor paging. A user can belong to many tenants, each with its own profile and preferences.
     *
     * @param string $userID id of the user to retrieve all associated tenants for
     * @param string|null $cursor Continue the pagination with the next cursor
     * @param int|null $limit The number of accounts to return
     * (defaults to 20, maximum value of 100)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        string $userID,
        ?string $cursor = null,
        ?int $limit = null,
        RequestOptions|array|null $requestOptions = null,
    ): TenantListResponse {
        $params = Util::removeNulls(['cursor' => $cursor, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($userID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Replaces all of a user's tenant memberships with the tenants you list, each optionally with a per-tenant profile that overrides their workspace profile. The user is removed from every tenant that isn't in the list. To add a user to one tenant and keep their other memberships, use `PUT /users/{user_id}/tenants/{tenant_id}`.
     *
     * @param string $userID The user's ID. This can be any uniquely identifiable string.
     * @param list<TenantAssociation|TenantAssociationShape> $tenants
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addMultiple(
        string $userID,
        array $tenants,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['tenants' => $tenants]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->addMultiple($userID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Adds a user to one tenant, optionally with a tenant-specific profile that overrides their workspace profile for sends in that tenant.
     *
     * @param string $tenantID path param: Id of the tenant the user should be added to
     * @param string $userID path param: Id of the user to be added to the supplied tenant
     * @param array<string,mixed>|null $profile Body param
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addSingle(
        string $tenantID,
        string $userID,
        ?array $profile = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['userID' => $userID, 'profile' => $profile]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->addSingle($tenantID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes a user from every tenant they belong to in one call. Their workspace-level profile is a separate resource.
     *
     * @param string $userID id of the user to be removed from the supplied tenant
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function removeAll(
        string $userID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->removeAll($userID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Removes a user from one tenant. Their other tenant memberships and workspace profile are managed through separate endpoints.
     *
     * @param string $tenantID id of the tenant the user should be removed from
     * @param string $userID id of the user to be removed from the supplied tenant
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function removeSingle(
        string $tenantID,
        string $userID,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['userID' => $userID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->removeSingle($tenantID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
