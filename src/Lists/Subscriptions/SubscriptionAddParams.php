<?php

declare(strict_types=1);

namespace Courier\Lists\Subscriptions;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;
use Courier\Lists\PutSubscriptionsRecipient;

/**
 * Subscribes additional users to the list, without modifying existing subscriptions. A user who is already subscribed keeps their stored subscription preferences, and any preferences you send for them are merged into the stored ones: each notification you include is updated, and the others stay as they are. If the list does not exist, it will be automatically created. Returns 409 if the list is archived, or if a subscription keeps changing while it is being updated.
 *
 * @see Courier\Services\Lists\SubscriptionsService::add()
 *
 * @phpstan-import-type PutSubscriptionsRecipientShape from \Courier\Lists\PutSubscriptionsRecipient
 *
 * @phpstan-type SubscriptionAddParamsShape = array{
 *   recipients: list<PutSubscriptionsRecipient|PutSubscriptionsRecipientShape>,
 *   idempotencyKey?: string|null,
 *   xIdempotencyExpiration?: string|null,
 * }
 */
final class SubscriptionAddParams implements BaseModel
{
    /** @use SdkModel<SubscriptionAddParamsShape> */
    use SdkModel;
    use SdkParams;

    /** @var list<PutSubscriptionsRecipient> $recipients */
    #[Required(list: PutSubscriptionsRecipient::class)]
    public array $recipients;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xIdempotencyExpiration;

    /**
     * `new SubscriptionAddParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SubscriptionAddParams::with(recipients: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SubscriptionAddParams)->withRecipients(...)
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
     * @param list<PutSubscriptionsRecipient|PutSubscriptionsRecipientShape> $recipients
     */
    public static function with(
        array $recipients,
        ?string $idempotencyKey = null,
        ?string $xIdempotencyExpiration = null,
    ): self {
        $self = new self;

        $self['recipients'] = $recipients;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xIdempotencyExpiration && $self['xIdempotencyExpiration'] = $xIdempotencyExpiration;

        return $self;
    }

    /**
     * @param list<PutSubscriptionsRecipient|PutSubscriptionsRecipientShape> $recipients
     */
    public function withRecipients(array $recipients): self
    {
        $self = clone $this;
        $self['recipients'] = $recipients;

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
