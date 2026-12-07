<?php

declare(strict_types=1);

namespace Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step;

use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationFetchDataStep\Action;
use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationFetchDataStep\MergeStrategy;
use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationFetchDataStep\Webhook;
use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type WebhookShape from \Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationFetchDataStep\Webhook
 *
 * @phpstan-type AutomationFetchDataStepShape = array{
 *   action: Action|value-of<Action>,
 *   webhook: Webhook|WebhookShape,
 *   if?: string|null,
 *   mergeStrategy?: null|MergeStrategy|value-of<MergeStrategy>,
 *   ref?: string|null,
 * }
 */
final class AutomationFetchDataStep implements BaseModel
{
    /** @use SdkModel<AutomationFetchDataStepShape> */
    use SdkModel;

    /** @var value-of<Action> $action */
    #[Required(enum: Action::class)]
    public string $action;

    #[Required]
    public Webhook $webhook;

    /**
     * A boolean expression that decides whether the step runs. It can read the data of earlier steps through their `ref`. Leave it out to always run the step.
     */
    #[Optional(nullable: true)]
    public ?string $if;

    /** @var value-of<MergeStrategy>|null $mergeStrategy */
    #[Optional('merge_strategy', enum: MergeStrategy::class, nullable: true)]
    public ?string $mergeStrategy;

    /**
     * A name for this step, so later steps can read its data.
     */
    #[Optional(nullable: true)]
    public ?string $ref;

    /**
     * `new AutomationFetchDataStep()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AutomationFetchDataStep::with(action: ..., webhook: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AutomationFetchDataStep)->withAction(...)->withWebhook(...)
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
     * @param Webhook|WebhookShape $webhook
     * @param MergeStrategy|value-of<MergeStrategy>|null $mergeStrategy
     */
    public static function with(
        Action|string $action,
        Webhook|array $webhook,
        ?string $if = null,
        MergeStrategy|string|null $mergeStrategy = null,
        ?string $ref = null,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['webhook'] = $webhook;

        null !== $if && $self['if'] = $if;
        null !== $mergeStrategy && $self['mergeStrategy'] = $mergeStrategy;
        null !== $ref && $self['ref'] = $ref;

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

    /**
     * @param Webhook|WebhookShape $webhook
     */
    public function withWebhook(Webhook|array $webhook): self
    {
        $self = clone $this;
        $self['webhook'] = $webhook;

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
     * @param MergeStrategy|value-of<MergeStrategy>|null $mergeStrategy
     */
    public function withMergeStrategy(
        MergeStrategy|string|null $mergeStrategy
    ): self {
        $self = clone $this;
        $self['mergeStrategy'] = $mergeStrategy;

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
}
