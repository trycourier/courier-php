<?php

declare(strict_types=1);

namespace Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step;

use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationInvokeStep\Action;
use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * @phpstan-type AutomationInvokeStepShape = array{
 *   action: Action|value-of<Action>,
 *   template: string,
 *   if?: string|null,
 *   ref?: string|null,
 * }
 */
final class AutomationInvokeStep implements BaseModel
{
    /** @use SdkModel<AutomationInvokeStepShape> */
    use SdkModel;

    /** @var value-of<Action> $action */
    #[Required(enum: Action::class)]
    public string $action;

    #[Required]
    public string $template;

    /**
     * A boolean expression that decides whether the step runs. It can read the data of earlier steps through their `ref`. Leave it out to always run the step.
     */
    #[Optional(nullable: true)]
    public ?string $if;

    /**
     * A name for this step, so later steps can read its data.
     */
    #[Optional(nullable: true)]
    public ?string $ref;

    /**
     * `new AutomationInvokeStep()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AutomationInvokeStep::with(action: ..., template: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AutomationInvokeStep)->withAction(...)->withTemplate(...)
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
     */
    public static function with(
        Action|string $action,
        string $template,
        ?string $if = null,
        ?string $ref = null,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['template'] = $template;

        null !== $if && $self['if'] = $if;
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

    public function withTemplate(string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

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
     * A name for this step, so later steps can read its data.
     */
    public function withRef(?string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }
}
