<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\ElementalHTMLNodeWithType\Type;

/**
 * Raw HTML string inside an Elemental document. When rendering a message, this node is turned into output only for the email channel; for other channels it produces no blocks.
 *
 * @phpstan-import-type LocaleItemShape from \Courier\LocaleItem
 *
 * @phpstan-type ElementalHTMLNodeWithTypeShape = array{
 *   channels?: list<string>|null,
 *   if?: string|null,
 *   loop?: string|null,
 *   ref?: string|null,
 *   content: string,
 *   locales?: array<string,LocaleItem|LocaleItemShape>|null,
 *   type: Type|value-of<Type>,
 * }
 */
final class ElementalHTMLNodeWithType implements BaseModel
{
    /** @use SdkModel<ElementalHTMLNodeWithTypeShape> */
    use SdkModel;

    /** @var list<string>|null $channels */
    #[Optional(list: 'string', nullable: true)]
    public ?array $channels;

    #[Optional(nullable: true)]
    public ?string $if;

    #[Optional(nullable: true)]
    public ?string $loop;

    #[Optional(nullable: true)]
    public ?string $ref;

    /**
     * Raw HTML string to render inside the notification. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both.
     */
    #[Required]
    public string $content;

    /**
     * Region specific content. See [locales docs](https://www.courier.com/docs/platform/content/elemental/locales/) for more details.
     *
     * @var array<string,LocaleItem>|null $locales
     */
    #[Optional(map: LocaleItem::class, nullable: true)]
    public ?array $locales;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new ElementalHTMLNodeWithType()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ElementalHTMLNodeWithType::with(content: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ElementalHTMLNodeWithType)->withContent(...)->withType(...)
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
     * @param Type|value-of<Type> $type
     * @param list<string>|null $channels
     * @param array<string,LocaleItem|LocaleItemShape>|null $locales
     */
    public static function with(
        string $content,
        Type|string $type,
        ?array $channels = null,
        ?string $if = null,
        ?string $loop = null,
        ?string $ref = null,
        ?array $locales = null,
    ): self {
        $self = new self;

        $self['content'] = $content;
        $self['type'] = $type;

        null !== $channels && $self['channels'] = $channels;
        null !== $if && $self['if'] = $if;
        null !== $loop && $self['loop'] = $loop;
        null !== $ref && $self['ref'] = $ref;
        null !== $locales && $self['locales'] = $locales;

        return $self;
    }

    /**
     * @param list<string>|null $channels
     */
    public function withChannels(?array $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    public function withIf(?string $if): self
    {
        $self = clone $this;
        $self['if'] = $if;

        return $self;
    }

    public function withLoop(?string $loop): self
    {
        $self = clone $this;
        $self['loop'] = $loop;

        return $self;
    }

    public function withRef(?string $ref): self
    {
        $self = clone $this;
        $self['ref'] = $ref;

        return $self;
    }

    /**
     * Raw HTML string to render inside the notification. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both.
     */
    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Region specific content. See [locales docs](https://www.courier.com/docs/platform/content/elemental/locales/) for more details.
     *
     * @param array<string,LocaleItem|LocaleItemShape>|null $locales
     */
    public function withLocales(?array $locales): self
    {
        $self = clone $this;
        $self['locales'] = $locales;

        return $self;
    }

    /**
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
