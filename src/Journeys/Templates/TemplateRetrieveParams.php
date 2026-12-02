<?php

declare(strict_types=1);

namespace Courier\Journeys\Templates;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;

/**
 * Returns a journey's own notification template with its name, brand, subscription topic, and content. Defaults to the published version. Pass `version: draft` for a template that was never published.
 *
 * @see Courier\Services\Journeys\TemplatesService::retrieve()
 *
 * @phpstan-type TemplateRetrieveParamsShape = array{
 *   templateID: string, version?: string|null
 * }
 */
final class TemplateRetrieveParams implements BaseModel
{
    /** @use SdkModel<TemplateRetrieveParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $templateID;

    /**
     * Version to retrieve. One of "draft", "published", or a version string like "v001". Defaults to "published", so a template that was never published needs "draft".
     */
    #[Optional]
    public ?string $version;

    /**
     * `new TemplateRetrieveParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TemplateRetrieveParams::with(templateID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TemplateRetrieveParams)->withTemplateID(...)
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
     */
    public static function with(
        string $templateID,
        ?string $version = null
    ): self {
        $self = new self;

        $self['templateID'] = $templateID;

        null !== $version && $self['version'] = $version;

        return $self;
    }

    public function withTemplateID(string $templateID): self
    {
        $self = clone $this;
        $self['templateID'] = $templateID;

        return $self;
    }

    /**
     * Version to retrieve. One of "draft", "published", or a version string like "v001". Defaults to "published", so a template that was never published needs "draft".
     */
    public function withVersion(string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
