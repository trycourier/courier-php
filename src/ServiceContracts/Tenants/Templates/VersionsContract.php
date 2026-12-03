<?php

declare(strict_types=1);

namespace Courier\ServiceContracts\Tenants\Templates;

use Courier\Core\Exceptions\APIException;
use Courier\RequestOptions;
use Courier\Tenants\BaseTemplateTenantAssociation;

/**
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
interface VersionsContract
{
    /**
     * @api
     *
     * @param string $version Version of the template to retrieve. Accepts "latest", "published", or a version string, which is "v" followed by an ISO 8601 timestamp (e.g., "v2026-11-20T15:04:05.123Z"). Copy one from the `version` field that listing or reading the tenant's templates returns.
     * @param string $tenantID id of the tenant for which to retrieve the template
     * @param string $templateID id of the template to be retrieved
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $version,
        string $tenantID,
        string $templateID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseTemplateTenantAssociation;
}
