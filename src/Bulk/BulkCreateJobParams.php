<?php

declare(strict_types=1);

namespace Courier\Bulk;

use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Concerns\SdkParams;
use Courier\Core\Contracts\BaseModel;

/**
 * Creates a bulk job that sends one message to many users. `{"message": {"event": "..."}}` sends the template an event maps to, to each user's `recipient`. To send a send-style message to each user's `to` instead, add `message.message` with a `template` or `content`: the job then ignores `message.event`, which is still required. Add users with `POST /bulk/{job_id}`, then start the job with `POST /bulk/{job_id}/run`.
 *
 * @see Courier\Services\BulkService::createJob()
 *
 * @phpstan-import-type InboundBulkMessageShape from \Courier\Bulk\InboundBulkMessage
 *
 * @phpstan-type BulkCreateJobParamsShape = array{
 *   message: InboundBulkMessage|InboundBulkMessageShape
 * }
 */
final class BulkCreateJobParams implements BaseModel
{
    /** @use SdkModel<BulkCreateJobParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The message every user in the job gets. By default the job sends the template that `event` maps to, to each user's `recipient`. Set `message` instead to send a send-style message (a `template` or `content`) to each user's `to`. `event` is still required then, but ignored.
     */
    #[Required]
    public InboundBulkMessage $message;

    /**
     * `new BulkCreateJobParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BulkCreateJobParams::with(message: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BulkCreateJobParams)->withMessage(...)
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
     * @param InboundBulkMessage|InboundBulkMessageShape $message
     */
    public static function with(InboundBulkMessage|array $message): self
    {
        $self = new self;

        $self['message'] = $message;

        return $self;
    }

    /**
     * The message every user in the job gets. By default the job sends the template that `event` maps to, to each user's `recipient`. Set `message` instead to send a send-style message (a `template` or `content`) to each user's `to`. `event` is still required then, but ignored.
     *
     * @param InboundBulkMessage|InboundBulkMessageShape $message
     */
    public function withMessage(InboundBulkMessage|array $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }
}
