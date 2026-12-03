<?php

declare(strict_types=1);

namespace Courier\ServiceContracts\Tenants\Templates;

use Courier\Core\Contracts\BaseResponse;
use Courier\Core\Exceptions\APIException;
use Courier\RequestOptions;
use Courier\Tenants\BaseTemplateTenantAssociation;
use Courier\Tenants\Templates\Versions\VersionRetrieveParams;

/**
 * @phpstan-import-type RequestOpts from \Courier\RequestOptions
 */
interface VersionsRawContract
{
    /**
     * @api
     *
     * @param string $version Version of the template to retrieve. Accepts "latest", "published", or a version string, which is "v" followed by an ISO 8601 timestamp (e.g., "v2026-11-20T15:04:05.123Z"). Copy one from the `version` field that listing or reading the tenant's templates returns.
     * @param array<string,mixed>|VersionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BaseTemplateTenantAssociation>
     *
     * @throws APIException
     */
    public function retrieve(
        string $version,
        array|VersionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
