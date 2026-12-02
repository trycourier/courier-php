<?php

declare(strict_types=1);

namespace Courier\Users\Tenants;

use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;
use Courier\Tenants\TenantAssociation;

/**
 * Replaces all of a user's tenant memberships with the tenants you list, each optionally with a per-tenant profile that overrides their workspace profile. The user is removed from every tenant that isn't in the list. To add a user to one tenant and keep their other memberships, use `PUT /users/{user_id}/tenants/{tenant_id}`.
 *
 * @see Courier\Services\Users\TenantsService::addMultiple()
 *
 * @phpstan-import-type TenantAssociationShape from \Courier\Tenants\TenantAssociation
 *
 * @phpstan-type TenantAddMultipleParamsShape = array{
 *   tenants: list<TenantAssociation|TenantAssociationShape>
 * }
 */
final class TenantAddMultipleParams implements BaseModel
{
    /** @use SdkModel<TenantAddMultipleParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var list<TenantAssociation> $tenants */
    #[Required(list: TenantAssociation::class)]
    public array $tenants;

    /**
     * `new TenantAddMultipleParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TenantAddMultipleParams::with(tenants: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TenantAddMultipleParams)->withTenants(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<TenantAssociation|TenantAssociationShape> $tenants
     */
    public static function with(array $tenants): self
    {
        $self = new self;

        $self['tenants'] = $tenants;

        return $self;
    }

    /**
     * @param list<TenantAssociation|TenantAssociationShape> $tenants
     */
    public function withTenants(array $tenants): self
    {
        $self = clone $this;
        $self['tenants'] = $tenants;

        return $self;
    }
}
