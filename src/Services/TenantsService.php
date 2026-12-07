<?php

declare(strict_types=1);

namespace Courier\Services;

use Courier\Client;
use Courier\Core\Exceptions\APIException;
use Courier\Core\Util;
use Courier\RequestOptions;
use Courier\ServiceContracts\TenantsContract;
use Courier\Services\Tenants\PreferencesService;
use Courier\Services\Tenants\TemplatesService;
use Courier\Tenants\DefaultPreferences;
use Courier\Tenants\Tenant;
use Courier\Tenants\TenantListResponse;
use Courier\Tenants\TenantListUsersResponse;

/**
 * Manage tenants — the organizations, teams, or accounts your users belong to — along with their users and default preferences.
 *
 * @phpstan-import-type DefaultPreferencesShape from \Courier\Tenants\DefaultPreferences
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
final class TenantsService implements TenantsContract
{
    /**
     * @api
     */
    public TenantsRawService $raw;

    /**
     * @api
     */
    public PreferencesService $preferences;

    /**
     * @api
     */
    public TemplatesService $templates;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TenantsRawService($client);
        $this->preferences = new PreferencesService($client);
        $this->templates = new TemplatesService($client);
    }

    /**
     * @api
     *
     * Returns one tenant with its name, parent tenant id, default preferences, properties, and the user profile applied to its members.
     *
     * @param string $tenantID a unique identifier representing the tenant to be returned
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $tenantID,
        RequestOptions|array|null $requestOptions = null
    ): Tenant {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($tenantID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Creates or replaces a tenant from a name, parent, brand, properties, and default preferences supplied in the request body.
     *
     * This replaces the whole tenant: a field left out of the body is cleared. To change one field, retrieve the tenant first and send it back with your change.
     *
     * @param string $tenantID a unique identifier representing the tenant to be returned
     * @param string $name name of the tenant
     * @param string|null $brandID brand to be used for the account when one is not specified by the send call
     * @param DefaultPreferences|DefaultPreferencesShape|null $defaultPreferences defines the preferences used for the tenant when the user hasn't specified their own
     * @param string|null $parentTenantID tenant's parent id (if any)
     * @param array<string,mixed>|null $properties arbitrary properties accessible to a template
     * @param array<string,mixed>|null $userProfile a user profile object merged with user profile on send
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $tenantID,
        string $name,
        ?string $brandID = null,
        DefaultPreferences|array|null $defaultPreferences = null,
        ?string $parentTenantID = null,
        ?array $properties = null,
        ?array $userProfile = null,
        RequestOptions|array|null $requestOptions = null,
    ): Tenant {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'brandID' => $brandID,
                'defaultPreferences' => $defaultPreferences,
                'parentTenantID' => $parentTenantID,
                'properties' => $properties,
                'userProfile' => $userProfile,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($tenantID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Lists the workspace's tenants, each carrying a name, parent tenant, properties, and default preferences. Paged.
     *
     * @param string|null $cursor Continue the pagination with the next cursor
     * @param int|null $limit The number of tenants to return
     * (defaults to 20, maximum value of 100)
     * @param string|null $parentTenantID Filter the list of tenants by parent_id
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        ?int $limit = null,
        ?string $parentTenantID = null,
        RequestOptions|array|null $requestOptions = null,
    ): TenantListResponse {
        $params = Util::removeNulls(
            [
                'cursor' => $cursor,
                'limit' => $limit,
                'parentTenantID' => $parentTenantID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deletes a tenant. Its members' workspace-level profiles and preferences live outside the tenant and are managed separately.
     *
     * @param string $tenantID id of the tenant to be deleted
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $tenantID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($tenantID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Returns the users belonging to a tenant with cursor paging. Use it to see who a tenant-scoped send will reach.
     *
     * @param string $tenantID id of the tenant for user membership
     * @param string|null $cursor Continue the pagination with the next cursor
     * @param int|null $limit The number of accounts to return
     * (defaults to 20, maximum value of 100)
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listUsers(
        string $tenantID,
        ?string $cursor = null,
        ?int $limit = null,
        RequestOptions|array|null $requestOptions = null,
    ): TenantListUsersResponse {
        $params = Util::removeNulls(['cursor' => $cursor, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->listUsers($tenantID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
