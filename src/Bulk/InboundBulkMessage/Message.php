<?php

declare(strict_types=1);

namespace Courier\Bulk\InboundBulkMessage;

use Courier\Bulk\InboundBulkMessage\Message\Metadata;
use Courier\Channel;
use Courier\Core\Attributes\Optional;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\ElementalContent;
use Courier\ElementalContentSugar;
use Courier\MessageProvidersType;
use Courier\MessageRouting;

/**
 * A send-style message to send to each user's `to`. When set, the job sends this and ignores `event`.
 *
 * @phpstan-import-type ContentVariants from \Courier\Bulk\InboundBulkMessage\Message\Content
 * @phpstan-import-type ChannelShape from \Courier\Channel
 * @phpstan-import-type ContentShape from \Courier\Bulk\InboundBulkMessage\Message\Content
 * @phpstan-import-type MetadataShape from \Courier\Bulk\InboundBulkMessage\Message\Metadata
 * @phpstan-import-type MessageProvidersTypeShape from \Courier\MessageProvidersType
 * @phpstan-import-type MessageRoutingShape from \Courier\MessageRouting
 *
 * @phpstan-type MessageShape = array{
 *   brandID?: string|null,
 *   channels?: array<string,Channel|ChannelShape>|null,
 *   content?: ContentShape|null,
 *   data?: array<string,mixed>|null,
 *   metadata?: null|Metadata|MetadataShape,
 *   providers?: array<string,MessageProvidersType|MessageProvidersTypeShape>|null,
 *   routing?: null|MessageRouting|MessageRoutingShape,
 *   template?: string|null,
 * }
 */
final class Message implements BaseModel
{
    /** @use SdkModel<MessageShape> */
    use SdkModel;

    #[Optional('brand_id')]
    public ?string $brandID;

    /** @var array<string,Channel>|null $channels */
    #[Optional(map: Channel::class)]
    public ?array $channels;

    /**
     * Elemental content to send instead of a template.
     *
     * @var ContentVariants|null $content
     */
    #[Optional]
    public ElementalContentSugar|ElementalContent|null $content;

    /**
     * Data for every user, merged with each user's own `data`.
     *
     * @var array<string,mixed>|null $data
     */
    #[Optional(map: 'mixed')]
    public ?array $data;

    #[Optional]
    public ?Metadata $metadata;

    /** @var array<string,MessageProvidersType>|null $providers */
    #[Optional(map: MessageProvidersType::class)]
    public ?array $providers;

    #[Optional]
    public ?MessageRouting $routing;

    /**
     * Template ID or alias to send.
     */
    #[Optional]
    public ?string $template;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param array<string,Channel|ChannelShape>|null $channels
     * @param ContentShape|null $content
     * @param array<string,mixed>|null $data
     * @param Metadata|MetadataShape|null $metadata
     * @param array<string,MessageProvidersType|MessageProvidersTypeShape>|null $providers
     * @param MessageRouting|MessageRoutingShape|null $routing
     */
    public static function with(
        ?string $brandID = null,
        ?array $channels = null,
        ElementalContentSugar|array|ElementalContent|null $content = null,
        ?array $data = null,
        Metadata|array|null $metadata = null,
        ?array $providers = null,
        MessageRouting|array|null $routing = null,
        ?string $template = null,
    ): self {
        $self = new self;

        null !== $brandID && $self['brandID'] = $brandID;
        null !== $channels && $self['channels'] = $channels;
        null !== $content && $self['content'] = $content;
        null !== $data && $self['data'] = $data;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $providers && $self['providers'] = $providers;
        null !== $routing && $self['routing'] = $routing;
        null !== $template && $self['template'] = $template;

        return $self;
    }

    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * @param array<string,Channel|ChannelShape> $channels
     */
    public function withChannels(array $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * Elemental content to send instead of a template.
     *
     * @param ContentShape $content
     */
    public function withContent(
        ElementalContentSugar|array|ElementalContent $content
    ): self {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Data for every user, merged with each user's own `data`.
     *
     * @param array<string,mixed> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * @param Metadata|MetadataShape $metadata
     */
    public function withMetadata(Metadata|array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * @param array<string,MessageProvidersType|MessageProvidersTypeShape> $providers
     */
    public function withProviders(array $providers): self
    {
        $self = clone $this;
        $self['providers'] = $providers;

        return $self;
    }

    /**
     * @param MessageRouting|MessageRoutingShape $routing
     */
    public function withRouting(MessageRouting|array $routing): self
    {
        $self = clone $this;
        $self['routing'] = $routing;

        return $self;
    }

    /**
     * Template ID or alias to send.
     */
    public function withTemplate(string $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
