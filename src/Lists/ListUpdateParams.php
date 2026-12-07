<?php

declare(strict_types=1);

namespace Courier\Lists;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;
use Courier\RecipientPreferences;

/**
 * Creates or replaces a list from a name and preferences. Subscribers are managed through the separate subscriptions endpoints.
 *
 * This replaces the list's name and preferences: a field left out of the body is cleared. To change one field, retrieve the list first and send it back with your change.
 *
 * @see Courier\Services\ListsService::update()
 *
 * @phpstan-import-type RecipientPreferencesShape from \Courier\RecipientPreferences
 *
 * @phpstan-type ListUpdateParamsShape = array{
 *   name: string,
 *   preferences?: null|RecipientPreferences|RecipientPreferencesShape,
 * }
 */
final class ListUpdateParams implements BaseModel
{
    /** @use SdkModel<ListUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $name;

    #[Optional(nullable: true)]
    public ?RecipientPreferences $preferences;

    /**
     * `new ListUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ListUpdateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ListUpdateParams)->withName(...)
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
     * @param RecipientPreferences|RecipientPreferencesShape|null $preferences
     */
    public static function with(
        string $name,
        RecipientPreferences|array|null $preferences = null
    ): self {
        $self = new self;

        $self['name'] = $name;

        null !== $preferences && $self['preferences'] = $preferences;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * @param RecipientPreferences|RecipientPreferencesShape|null $preferences
     */
    public function withPreferences(
        RecipientPreferences|array|null $preferences
    ): self {
        $self = clone $this;
        $self['preferences'] = $preferences;

        return $self;
    }
}
