<?php

declare(strict_types=1);

namespace Courier\Profiles;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\RecipientPreferences;

/**
 * @phpstan-import-type RecipientPreferencesShape from \Courier\RecipientPreferences
 *
 * @phpstan-type ProfileGetResponseShape = array{
 *   profile: array<string,mixed>,
 *   preferences?: null|RecipientPreferences|RecipientPreferencesShape,
 * }
 */
final class ProfileGetResponse implements BaseModel
{
    /** @use SdkModel<ProfileGetResponseShape> */
    use SdkModel;

    /** @var array<string,mixed> $profile */
    #[Required(map: 'mixed')]
    public array $profile;

    /**
     * The legacy per-notification and per-category preferences: an object with `notifications` (keyed by notification template ID) and `categories` (keyed by category ID), or `{}` when none are set. Sends still apply them, and replacing the profile leaves them unchanged. Subscription topic preferences are at `GET /users/{user_id}/preferences`.
     */
    #[Optional(nullable: true)]
    public ?RecipientPreferences $preferences;

    /**
     * `new ProfileGetResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ProfileGetResponse::with(profile: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ProfileGetResponse)->withProfile(...)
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
     * @param array<string,mixed> $profile
     * @param RecipientPreferences|RecipientPreferencesShape|null $preferences
     */
    public static function with(
        array $profile,
        RecipientPreferences|array|null $preferences = null
    ): self {
        $self = new self;

        $self['profile'] = $profile;

        null !== $preferences && $self['preferences'] = $preferences;

        return $self;
    }

    /**
     * @param array<string,mixed> $profile
     */
    public function withProfile(array $profile): self
    {
        $self = clone $this;
        $self['profile'] = $profile;

        return $self;
    }

    /**
     * The legacy per-notification and per-category preferences: an object with `notifications` (keyed by notification template ID) and `categories` (keyed by category ID), or `{}` when none are set. Sends still apply them, and replacing the profile leaves them unchanged. Subscription topic preferences are at `GET /users/{user_id}/preferences`.
     *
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
