<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\ElementalActionNode\Style;
use Courier\ElementalActionNodeWithType\Type;

/**
 * Allows the user to execute an action. Can be a button or a link.
 *
 * @phpstan-import-type LocaleItemShape from \Courier\LocaleItem
 *
 * @phpstan-type ElementalActionNodeWithTypeShape = array{
 *   channels?: list<string>|null,
 *   if?: string|null,
 *   loop?: string|null,
 *   ref?: string|null,
 *   content: string,
 *   href: string,
 *   actionID?: string|null,
 *   align?: null|Alignment|value-of<Alignment>,
 *   backgroundColor?: string|null,
 *   borderRadius?: string|null,
 *   borderSize?: string|null,
 *   disableTracking?: bool|null,
 *   fontSize?: string|null,
 *   locales?: array<string,LocaleItem|LocaleItemShape>|null,
 *   padding?: string|null,
 *   style?: null|Style|value-of<Style>,
 *   type: Type|value-of<Type>,
 * }
 */
final class ElementalActionNodeWithType implements BaseModel
{
    /** @use SdkModel<ElementalActionNodeWithTypeShape> */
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
     * The text content of the action shown to the user. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both.
     */
    #[Required]
    public string $content;

    /**
     * The target URL of the action. Supports Handlebars, resolved the same way as `content`.
     */
    #[Required]
    public string $href;

    /**
     * A unique id used to identify the action when it is executed.
     */
    #[Optional('action_id', nullable: true)]
    public ?string $actionID;

    /** @var value-of<Alignment>|null $align */
    #[Optional(enum: Alignment::class)]
    public ?string $align;

    /**
     * The background color of the action button.
     */
    #[Optional('background_color', nullable: true)]
    public ?string $backgroundColor;

    /**
     * CSS border-radius applied to the action button. For example, `4px`.
     */
    #[Optional('border_radius', nullable: true)]
    public ?string $borderRadius;

    /**
     * CSS border width applied to the action button. For example, `1px`.
     */
    #[Optional('border_size', nullable: true)]
    public ?string $borderSize;

    /**
     * When true, the action's href is not rewritten for click-through tracking, even when click-through tracking is enabled for the workspace.
     */
    #[Optional('disable_tracking', nullable: true)]
    public ?bool $disableTracking;

    /**
     * CSS font-size applied to the action button label. For example, `14px`.
     */
    #[Optional('font_size', nullable: true)]
    public ?string $fontSize;

    /**
     * Region specific content. See [locales docs](https://www.courier.com/docs/platform/content/elemental/locales/) for more details.
     *
     * @var array<string,LocaleItem>|null $locales
     */
    #[Optional(map: LocaleItem::class, nullable: true)]
    public ?array $locales;

    /**
     * CSS padding applied to the action button. For example, `8px 16px`.
     */
    #[Optional(nullable: true)]
    public ?string $padding;

    /**
     * How prominent the action should be. `button` is the default, `secondary` and `tertiary` are the other two button styles, and `link` renders as inline text rather than a button.
     *
     * Each channel draws these as closely as its medium allows. Email fills `button`, outlines `secondary`, and underlines `tertiary`. The in-app Inbox fills `button`, outlines `secondary`, and draws `tertiary` as a solid button. Slack renders all three as Block Kit buttons, with `secondary` in Slack's `primary` style and `tertiary` in its `danger` style.
     *
     * `background_color` is the fill for `button`, and the border and label color for `secondary`. For `tertiary` it colors the underline and label in email and the fill in the Inbox. It does not apply to `link`. An Inbox theme that sets its own action colors takes precedence over the template.
     *
     * @var value-of<Style>|null $style
     */
    #[Optional(enum: Style::class, nullable: true)]
    public ?string $style;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new ElementalActionNodeWithType()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ElementalActionNodeWithType::with(content: ..., href: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ElementalActionNodeWithType)
     *   ->withContent(...)
     *   ->withHref(...)
     *   ->withType(...)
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
     * @param Alignment|value-of<Alignment>|null $align
     * @param array<string,LocaleItem|LocaleItemShape>|null $locales
     * @param Style|value-of<Style>|null $style
     */
    public static function with(
        string $content,
        string $href,
        Type|string $type,
        ?array $channels = null,
        ?string $if = null,
        ?string $loop = null,
        ?string $ref = null,
        ?string $actionID = null,
        Alignment|string|null $align = null,
        ?string $backgroundColor = null,
        ?string $borderRadius = null,
        ?string $borderSize = null,
        ?bool $disableTracking = null,
        ?string $fontSize = null,
        ?array $locales = null,
        ?string $padding = null,
        Style|string|null $style = null,
    ): self {
        $self = new self;

        $self['content'] = $content;
        $self['href'] = $href;
        $self['type'] = $type;

        null !== $channels && $self['channels'] = $channels;
        null !== $if && $self['if'] = $if;
        null !== $loop && $self['loop'] = $loop;
        null !== $ref && $self['ref'] = $ref;
        null !== $actionID && $self['actionID'] = $actionID;
        null !== $align && $self['align'] = $align;
        null !== $backgroundColor && $self['backgroundColor'] = $backgroundColor;
        null !== $borderRadius && $self['borderRadius'] = $borderRadius;
        null !== $borderSize && $self['borderSize'] = $borderSize;
        null !== $disableTracking && $self['disableTracking'] = $disableTracking;
        null !== $fontSize && $self['fontSize'] = $fontSize;
        null !== $locales && $self['locales'] = $locales;
        null !== $padding && $self['padding'] = $padding;
        null !== $style && $self['style'] = $style;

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
     * The text content of the action shown to the user. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both.
     */
    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * The target URL of the action. Supports Handlebars, resolved the same way as `content`.
     */
    public function withHref(string $href): self
    {
        $self = clone $this;
        $self['href'] = $href;

        return $self;
    }

    /**
     * A unique id used to identify the action when it is executed.
     */
    public function withActionID(?string $actionID): self
    {
        $self = clone $this;
        $self['actionID'] = $actionID;

        return $self;
    }

    /**
     * @param Alignment|value-of<Alignment> $align
     */
    public function withAlign(Alignment|string $align): self
    {
        $self = clone $this;
        $self['align'] = $align;

        return $self;
    }

    /**
     * The background color of the action button.
     */
    public function withBackgroundColor(?string $backgroundColor): self
    {
        $self = clone $this;
        $self['backgroundColor'] = $backgroundColor;

        return $self;
    }

    /**
     * CSS border-radius applied to the action button. For example, `4px`.
     */
    public function withBorderRadius(?string $borderRadius): self
    {
        $self = clone $this;
        $self['borderRadius'] = $borderRadius;

        return $self;
    }

    /**
     * CSS border width applied to the action button. For example, `1px`.
     */
    public function withBorderSize(?string $borderSize): self
    {
        $self = clone $this;
        $self['borderSize'] = $borderSize;

        return $self;
    }

    /**
     * When true, the action's href is not rewritten for click-through tracking, even when click-through tracking is enabled for the workspace.
     */
    public function withDisableTracking(?bool $disableTracking): self
    {
        $self = clone $this;
        $self['disableTracking'] = $disableTracking;

        return $self;
    }

    /**
     * CSS font-size applied to the action button label. For example, `14px`.
     */
    public function withFontSize(?string $fontSize): self
    {
        $self = clone $this;
        $self['fontSize'] = $fontSize;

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
     * CSS padding applied to the action button. For example, `8px 16px`.
     */
    public function withPadding(?string $padding): self
    {
        $self = clone $this;
        $self['padding'] = $padding;

        return $self;
    }

    /**
     * How prominent the action should be. `button` is the default, `secondary` and `tertiary` are the other two button styles, and `link` renders as inline text rather than a button.
     *
     * Each channel draws these as closely as its medium allows. Email fills `button`, outlines `secondary`, and underlines `tertiary`. The in-app Inbox fills `button`, outlines `secondary`, and draws `tertiary` as a solid button. Slack renders all three as Block Kit buttons, with `secondary` in Slack's `primary` style and `tertiary` in its `danger` style.
     *
     * `background_color` is the fill for `button`, and the border and label color for `secondary`. For `tertiary` it colors the underline and label in email and the fill in the Inbox. It does not apply to `link`. An Inbox theme that sets its own action colors takes precedence over the template.
     *
     * @param Style|value-of<Style>|null $style
     */
    public function withStyle(Style|string|null $style): self
    {
        $self = clone $this;
        $self['style'] = $style;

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
