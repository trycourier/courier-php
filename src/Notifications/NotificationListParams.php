<?php

declare(strict_types=1);

namespace Courier\Notifications;

use Courier\Core\Attributes\Optional;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;

/**
 * Lists the workspace's notification templates. Each carries a name, tags, brand, routing, and its draft or published state.
 *
 * @see Courier\Services\NotificationsService::list()
 *
 * @phpstan-type NotificationListParamsShape = array{
 *   cursor?: string|null,
 *   eventID?: string|null,
 *   limit?: int|null,
 *   notes?: bool|null,
 *   tags?: string|null,
 * }
 */
final class NotificationListParams implements BaseModel
{
    /** @use SdkModel<NotificationListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Opaque pagination cursor from a previous response. Omit for the first page.
     */
    #[Optional(nullable: true)]
    public ?string $cursor;

    /**
     * Filter to templates linked to this event map ID.
     */
    #[Optional]
    public ?string $eventID;

    /**
     * The number of templates to return per page. Defaults to 25, with a maximum of 100.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Include template notes in the response. Only applies to legacy templates.
     */
    #[Optional(nullable: true)]
    public ?bool $notes;

    /**
     * Comma-delimited list of tag names. Only templates carrying all of the listed tags are returned. Matching is case-insensitive. Filtering is applied before pagination.
     */
    #[Optional]
    public ?string $tags;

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
        ?string $cursor = null,
        ?string $eventID = null,
        ?int $limit = null,
        ?bool $notes = null,
        ?string $tags = null,
    ): self {
        $self = new self;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $eventID && $self['eventID'] = $eventID;
        null !== $limit && $self['limit'] = $limit;
        null !== $notes && $self['notes'] = $notes;
        null !== $tags && $self['tags'] = $tags;

        return $self;
    }

    /**
     * Opaque pagination cursor from a previous response. Omit for the first page.
     */
    public function withCursor(?string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * Filter to templates linked to this event map ID.
     */
    public function withEventID(string $eventID): self
    {
        $self = clone $this;
        $self['eventID'] = $eventID;

        return $self;
    }

    /**
     * The number of templates to return per page. Defaults to 25, with a maximum of 100.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Include template notes in the response. Only applies to legacy templates.
     */
    public function withNotes(?bool $notes): self
    {
        $self = clone $this;
        $self['notes'] = $notes;

        return $self;
    }

    /**
     * Comma-delimited list of tag names. Only templates carrying all of the listed tags are returned. Matching is case-insensitive. Filtering is applied before pagination.
     */
    public function withTags(string $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }
}
