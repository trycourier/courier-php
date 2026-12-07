<?php

declare(strict_types=1);

namespace Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step;

use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendStep\Action;
use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * @phpstan-type AutomationSendStepShape = array{
 *   action: Action|value-of<Action>,
 *   brand?: string|null,
 *   data?: array<string,mixed>|null,
 *   idempotencyExpiry?: string|null,
 *   idempotencyKey?: string|null,
 *   if?: string|null,
 *   override?: array<string,mixed>|null,
 *   profile?: array<string,mixed>|null,
 *   recipient?: string|null,
 *   ref?: string|null,
 *   template?: string|null,
 * }
 */
final class AutomationSendStep implements BaseModel
{
    /** @use SdkModel<AutomationSendStepShape> */
    use SdkModel;

    /** @var value-of<Action> $action */
    #[Required(enum: Action::class)]
    public string $action;

    #[Optional(nullable: true)]
    public ?string $brand;

    /** @var array<string,mixed>|null $data */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $data;

    /**
     * When the step's idempotency key expires, as a Unix epoch timestamp in seconds or an ISO 8601 date string.
     */
    #[Optional('idempotency_expiry', nullable: true)]
    public ?string $idempotencyExpiry;

    /**
     * An idempotency key for the send this step makes, so the step sends at most once for the key.
     */
    #[Optional('idempotency_key', nullable: true)]
    public ?string $idempotencyKey;

    /**
     * A boolean expression that decides whether the step runs. It can read the data of earlier steps through their `ref`. Leave it out to always run the step.
     */
    #[Optional(nullable: true)]
    public ?string $if;

    /**
     * An object merged into the request Courier sends to the provider, to override properties or to use provider features Courier doesn't support natively.
     *
     * @var array<string,mixed>|null $override
     */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $override;

    /** @var array<string,mixed>|null $profile */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $profile;

    #[Optional(nullable: true)]
    public ?string $recipient;

    /**
     * A name for this step, so later steps can read its data.
     */
    #[Optional(nullable: true)]
    public ?string $ref;

    #[Optional(nullable: true)]
    public ?string $template;

    /**
     * `new AutomationSendStep()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AutomationSendStep::with(action: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AutomationSendStep)->withAction(...)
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
     * @param Action|value-of<Action> $action
     * @param array<string,mixed>|null $data
     * @param array<string,mixed>|null $override
     * @param array<string,mixed>|null $profile
     */
    public static function with(
        Action|string $action,
        ?string $brand = null,
        ?array $data = null,
        ?string $idempotencyExpiry = null,
        ?string $idempotencyKey = null,
        ?string $if = null,
        ?array $override = null,
        ?array $profile = null,
        ?string $recipient = null,
        ?string $ref = null,
        ?string $template = null,
    ): self {
        $self = new self;

        $self['action'] = $action;

        null !== $brand && $self['brand'] = $brand;
        null !== $data && $self['data'] = $data;
        null !== $idempotencyExpiry && $self['idempotencyExpiry'] = $idempotencyExpiry;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $if && $self['if'] = $if;
        null !== $override && $self['override'] = $override;
        null !== $profile && $self['profile'] = $profile;
        null !== $recipient && $self['recipient'] = $recipient;
        null !== $ref && $self['ref'] = $ref;
        null !== $template && $self['template'] = $template;

        return $self;
    }

    /**
     * @param Action|value-of<Action> $action
     */
    public function withAction(Action|string $action): self
    {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    public function withBrand(?string $brand): self
    {
        $self = clone $this;
        $self['brand'] = $brand;

        return $self;
    }

    /**
     * @param array<string,mixed>|null $data
     */
    public function withData(?array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * When the step's idempotency key expires, as a Unix epoch timestamp in seconds or an ISO 8601 date string.
     */
    public function withIdempotencyExpiry(?string $idempotencyExpiry): self
    {
        $self = clone $this;
        $self['idempotencyExpiry'] = $idempotencyExpiry;

        return $self;
    }

    /**
     * An idempotency key for the send this step makes, so the step sends at most once for the key.
     */
    public function withIdempotencyKey(?string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    /**
     * A boolean expression that decides whether the step runs. It can read the data of earlier steps through their `ref`. Leave it out to always run the step.
     */
    public function withIf(?string $if): self
    {
        $self = clone $this;
        $self['if'] = $if;

        return $self;
    }

    /**
     * An object merged into the request Courier sends to the provider, to override properties or to use provider features Courier doesn't support natively.
     *
     * @param array<string,mixed>|null $override
     */
    public function withOverride(?array $override): self
    {
        $self = clone $this;
        $self['override'] = $override;

        return $self;
    }

    /**
     * @param array<string,mixed>|null $profile
     */
    public function withProfile(?array $profile): self
    {
        $self = clone $this;
        $self['profile'] = $profile;

        return $self;
    }

    public function withRecipient(?string $recipient): self
    {
        $self = clone $this;
        $self['recipient'] = $recipient;

        return $self;
    }

    /**
     * A name for this step, so later steps can read its data.
     */
    public function withRef(?string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }

    public function withTemplate(?string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
