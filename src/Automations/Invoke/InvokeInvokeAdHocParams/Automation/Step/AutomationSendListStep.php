<?php

declare(strict_types=1);

namespace Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step;

use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep\Action;
use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep\DataSource;
use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DataSourceShape from \Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep\DataSource
 *
 * @phpstan-type AutomationSendListStepShape = array{
 *   action: Action|value-of<Action>,
 *   list: string,
 *   brand?: string|null,
 *   data?: array<string,mixed>|null,
 *   dataSource?: null|DataSource|DataSourceShape,
 *   idempotencyExpiry?: string|null,
 *   idempotencyKey?: string|null,
 *   if?: string|null,
 *   override?: array<string,mixed>|null,
 *   ref?: string|null,
 *   skipCondition?: string|null,
 *   template?: string|null,
 * }
 */
final class AutomationSendListStep implements BaseModel
{
    /** @use SdkModel<AutomationSendListStepShape> */
    use SdkModel;

    /** @var value-of<Action> $action */
    #[Required(enum: Action::class)]
    public string $action;

    #[Required]
    public string $list;

    #[Optional(nullable: true)]
    public ?string $brand;

    /** @var array<string,mixed>|null $data */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $data;

    /**
     * Fetches data from a webhook for each subscriber before the send.
     */
    #[Optional('data_source', nullable: true)]
    public ?DataSource $dataSource;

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

    /**
     * A name for this step, so later steps can read its data.
     */
    #[Optional(nullable: true)]
    public ?string $ref;

    /**
     * A boolean expression that skips the send when it is true.
     */
    #[Optional('skip_condition', nullable: true)]
    public ?string $skipCondition;

    /**
     * The notification template to send to each subscriber. Leave it out to use the `template` set on the automation invoke request.
     */
    #[Optional(nullable: true)]
    public ?string $template;

    /**
     * `new AutomationSendListStep()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AutomationSendListStep::with(action: ..., list: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AutomationSendListStep)->withAction(...)->withList(...)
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
     * @param DataSource|DataSourceShape|null $dataSource
     * @param array<string,mixed>|null $override
     */
    public static function with(
        Action|string $action,
        string $list,
        ?string $brand = null,
        ?array $data = null,
        DataSource|array|null $dataSource = null,
        ?string $idempotencyExpiry = null,
        ?string $idempotencyKey = null,
        ?string $if = null,
        ?array $override = null,
        ?string $ref = null,
        ?string $skipCondition = null,
        ?string $template = null,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['list'] = $list;

        null !== $brand && $self['brand'] = $brand;
        null !== $data && $self['data'] = $data;
        null !== $dataSource && $self['dataSource'] = $dataSource;
        null !== $idempotencyExpiry && $self['idempotencyExpiry'] = $idempotencyExpiry;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $if && $self['if'] = $if;
        null !== $override && $self['override'] = $override;
        null !== $ref && $self['ref'] = $ref;
        null !== $skipCondition && $self['skipCondition'] = $skipCondition;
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

    public function withList(string $list): self
    {
        $self = clone $this;
        $self['list'] = $list;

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
     * Fetches data from a webhook for each subscriber before the send.
     *
     * @param DataSource|DataSourceShape|null $dataSource
     */
    public function withDataSource(DataSource|array|null $dataSource): self
    {
        $self = clone $this;
        $self['dataSource'] = $dataSource;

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
     * A name for this step, so later steps can read its data.
     */
    public function withRef(?string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }

    /**
     * A boolean expression that skips the send when it is true.
     */
    public function withSkipCondition(?string $skipCondition): self
    {
        $self = clone $this;
        $self['skipCondition'] = $skipCondition;

        return $self;
    }

    /**
     * The notification template to send to each subscriber. Leave it out to use the `template` set on the automation invoke request.
     */
    public function withTemplate(?string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
