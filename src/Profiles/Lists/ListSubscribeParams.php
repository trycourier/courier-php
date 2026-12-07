<?php

declare(strict_types=1);

namespace Courier\Profiles\Lists;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;
use Courier\Profiles\SubscribeToListsRequestItem;

/**
 * Subscribes a user to one or more lists, creating any list that does not yet exist. Optional preferences apply to each subscription. For a list the user is already on, the stored subscription preferences are kept, and any preferences you send are merged into them: each notification you include is updated, and the others stay as they are. Returns 409 if a subscription keeps changing while it is being updated.
 *
 * @see Courier\Services\Profiles\ListsService::subscribe()
 *
 * @phpstan-import-type SubscribeToListsRequestItemShape from \Courier\Profiles\SubscribeToListsRequestItem
 *
 * @phpstan-type ListSubscribeParamsShape = array{
 *   lists: list<SubscribeToListsRequestItem|SubscribeToListsRequestItemShape>,
 *   idempotencyKey?: string|null,
 *   xIdempotencyExpiration?: string|null,
 * }
 */
final class ListSubscribeParams implements BaseModel
{
    /** @use SdkModel<ListSubscribeParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var list<SubscribeToListsRequestItem> $lists */
    #[Required(list: SubscribeToListsRequestItem::class)]
    public array $lists;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xIdempotencyExpiration;

    /**
     * `new ListSubscribeParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ListSubscribeParams::with(lists: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ListSubscribeParams)->withLists(...)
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
     * @param list<SubscribeToListsRequestItem|SubscribeToListsRequestItemShape> $lists
     */
    public static function with(
        array $lists,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
    ): self {
        $self = new self;

        $self['lists'] = $lists;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xIdempotencyExpiration && $self['xIdempotencyExpiration'] = $xIdempotencyExpiration;

        return $self;
    }

    /**
     * @param list<SubscribeToListsRequestItem|SubscribeToListsRequestItemShape> $lists
     */
    public function withLists(array $lists): self
    {
        $self = clone $this;
        $self['lists'] = $lists;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withXIdempotencyExpiration(
        string $xIdempotencyExpiration
    ): self {
        $self = clone $this;
        $self['xIdempotencyExpiration'] = $xIdempotencyExpiration;

        return $self;
    }
}
