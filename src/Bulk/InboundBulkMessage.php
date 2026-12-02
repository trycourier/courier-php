<?php

declare(strict_types=1);

namespace Courier\Bulk;

use Courier\Bulk\InboundBulkMessage\Message;
use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\Core\Conversion\MapOf;
use Courier\ElementalContent;
use Courier\ElementalContentSugar;

/**
 * The message every user in the job gets. By default the job sends the template that `event` maps to, to each user's `recipient`. Set `message` instead to send a send-style message (a `template` or `content`) to each user's `to`. `event` is still required then, but ignored.
 *
 * @phpstan-import-type ContentVariants from \Courier\Bulk\InboundBulkMessage\Content
 * @phpstan-import-type ContentShape from \Courier\Bulk\InboundBulkMessage\Content
 * @phpstan-import-type MessageShape from \Courier\Bulk\InboundBulkMessage\Message
 *
 * @phpstan-type InboundBulkMessageShape = array{
 *   event: string,
 *   brand?: string|null,
 *   content?: ContentShape|null,
 *   data?: array<string,mixed>|null,
 *   locale?: array<string,array<string,mixed>>|null,
 *   message?: null|Message|MessageShape,
 *   override?: array<string,mixed>|null,
 *   template?: string|null,
 * }
 */
final class InboundBulkMessage implements BaseModel
{
    /** @use SdkModel<InboundBulkMessageShape> */
    use SdkModel;

    /**
     * An event ID mapped to a template (for example `welcome-email`), or a template ID. Ignored when `message` is set.
     */
    #[Required]
    public string $event;

    #[Optional(nullable: true)]
    public ?string $brand;

    /**
     * @deprecated
     *
     * Ignored. To send Elemental content, put it in `message.content` instead of setting `event`.
     *
     * @var ContentVariants|null $content
     */
    #[Optional(nullable: true)]
    public ElementalContentSugar|ElementalContent|null $content;

    /** @var array<string,mixed>|null $data */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $data;

    /** @var array<string,array<string,mixed>>|null $locale */
    #[Optional(map: new MapOf('mixed'), nullable: true)]
    public ?array $locale;

    /**
     * A send-style message to send to each user's `to`. When set, the job sends this and ignores `event`.
     */
    #[Optional]
    public ?Message $message;

    /** @var array<string,mixed>|null $override */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $override;

    /**
     * @deprecated
     *
     * Ignored. To send a template, put it in `message.template` instead of setting `event`.
     */
    #[Optional(nullable: true)]
    public ?string $template;

    /**
     * `new InboundBulkMessage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * InboundBulkMessage::with(event: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new InboundBulkMessage)->withEvent(...)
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
     * @param ContentShape|null $content
     * @param array<string,mixed>|null $data
     * @param array<string,array<string,mixed>>|null $locale
     * @param Message|MessageShape|null $message
     * @param array<string,mixed>|null $override
     */
    public static function with(
        string $event,
        ?string $brand = null,
        ElementalContentSugar|array|ElementalContent|null $content = null,
        ?array $data = null,
        ?array $locale = null,
        Message|array|null $message = null,
        ?array $override = null,
        ?string $template = null,
    ): self {
        $self = new self;

        $self['event'] = $event;

        null !== $brand && $self['brand'] = $brand;
        null !== $content && $self['content'] = $content;
        null !== $data && $self['data'] = $data;
        null !== $locale && $self['locale'] = $locale;
        null !== $message && $self['message'] = $message;
        null !== $override && $self['override'] = $override;
        null !== $template && $self['template'] = $template;

        return $self;
    }

    /**
     * An event ID mapped to a template (for example `welcome-email`), or a template ID. Ignored when `message` is set.
     */
    public function withEvent(string $event): self
    {
        $self = clone $this;
        $self['event'] = $event;

        return $self;
    }

    public function withBrand(?string $brand): self
    {
        $self = clone $this;
        $self['brand'] = $brand;

        return $self;
    }

    /**
     * Ignored. To send Elemental content, put it in `message.content` instead of setting `event`.
     *
     * @param ContentShape|null $content
     */
    public function withContent(
        ElementalContentSugar|array|ElementalContent|null $content
    ): self {
        $self = clone $this;
        $self['content'] = $content;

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
     * @param array<string,array<string,mixed>>|null $locale
     */
    public function withLocale(?array $locale): self
    {
        $self = clone $this;
        $self['locale'] = $locale;

        return $self;
    }

    /**
     * A send-style message to send to each user's `to`. When set, the job sends this and ignores `event`.
     *
     * @param Message|MessageShape $message
     */
    public function withMessage(Message|array $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * @param array<string,mixed>|null $override
     */
    public function withOverride(?array $override): self
    {
        $self = clone $this;
        $self['override'] = $override;

        return $self;
    }

    /**
     * Ignored. To send a template, put it in `message.template` instead of setting `event`.
     */
    public function withTemplate(?string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
