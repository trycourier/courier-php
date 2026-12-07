<?php

declare(strict_types=1);

namespace Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep;

use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep\DataSource\MergeStrategy;
use Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep\DataSource\Webhook;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * Fetches data from a webhook for each subscriber before the send.
 *
 * @phpstan-import-type WebhookShape from \Courier\Automations\Invoke\InvokeInvokeAdHocParams\Automation\Step\AutomationSendListStep\DataSource\Webhook
 *
 * @phpstan-type DataSourceShape = array{
 *   mergeStrategy: MergeStrategy|value-of<MergeStrategy>,
 *   webhook: Webhook|WebhookShape,
 * }
 */
final class DataSource implements BaseModel
{
    /** @use SdkModel<DataSourceShape> */
    use SdkModel;

    /** @var value-of<MergeStrategy> $mergeStrategy */
    #[Required('merge_strategy', enum: MergeStrategy::class)]
    public string $mergeStrategy;

    #[Required]
    public Webhook $webhook;

    /**
     * `new DataSource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DataSource::with(mergeStrategy: ..., webhook: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DataSource)->withMergeStrategy(...)->withWebhook(...)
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
     * @param MergeStrategy|value-of<MergeStrategy> $mergeStrategy
     * @param Webhook|WebhookShape $webhook
     */
    public static function with(
        MergeStrategy|string $mergeStrategy,
        Webhook|array $webhook
    ): self {
        $self = new self;

        $self['mergeStrategy'] = $mergeStrategy;
        $self['webhook'] = $webhook;

        return $self;
    }

    /**
     * @param MergeStrategy|value-of<MergeStrategy> $mergeStrategy
     */
    public function withMergeStrategy(MergeStrategy|string $mergeStrategy): self
    {
        $self = clone $this;
        $self['mergeStrategy'] = $mergeStrategy;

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
}
