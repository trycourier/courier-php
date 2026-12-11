<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\ElementalTextContent\Type;

/**
 * One inline run of a text element: a `string` with `content`, a `link` with `content` and `href`, or an `img` with `src`. Style fields apply to the run.
 *
 * @phpstan-type ElementalTextContentShape = array{
 *   type: Type|value-of<Type>,
 *   altText?: string|null,
 *   backgroundColor?: string|null,
 *   bold?: bool|null,
 *   color?: string|null,
 *   content?: string|null,
 *   disableTracking?: bool|null,
 *   fontSize?: string|null,
 *   highlight?: string|null,
 *   href?: string|null,
 *   italic?: bool|null,
 *   src?: string|null,
 *   strikethrough?: bool|null,
 *   underline?: bool|null,
 *   width?: string|null,
 * }
 */
final class ElementalTextContent implements BaseModel
{
    /** @use SdkModel<ElementalTextContentShape> */
    use SdkModel;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Alternate text for an `img`.
     */
    #[Optional('alt_text')]
    public ?string $altText;

    /**
     * CSS background color behind the run's text, such as `#FFF59D`. Use a hex, `rgb()`, `hsl()`, or named color. Applies to email.
     */
    #[Optional('background_color')]
    public ?string $backgroundColor;

    #[Optional]
    public ?bool $bold;

    /**
     * CSS color of the run's text.
     */
    #[Optional]
    public ?string $color;

    /**
     * The run's text. Required for `string` and `link`. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both.
     */
    #[Optional]
    public ?string $content;

    /**
     * Turns off click tracking for a `link` or `img`.
     */
    #[Optional('disable_tracking')]
    public ?bool $disableTracking;

    /**
     * CSS font size of the run's text, such as `16px`.
     */
    #[Optional('font_size')]
    public ?string $fontSize;

    /**
     * CSS background color behind the run's text.
     */
    #[Optional]
    public ?string $highlight;

    /**
     * The URL a `link` (required) or an `img` opens. Supports Handlebars, resolved the same way as `content`.
     */
    #[Optional]
    public ?string $href;

    #[Optional]
    public ?bool $italic;

    /**
     * The image URL. Required for `img`.
     */
    #[Optional]
    public ?string $src;

    #[Optional]
    public ?bool $strikethrough;

    #[Optional]
    public ?bool $underline;

    /**
     * CSS width for an `img`, such as `50px`.
     */
    #[Optional]
    public ?string $width;

    /**
     * `new ElementalTextContent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ElementalTextContent::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ElementalTextContent)->withType(...)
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
     */
    public static function with(
        Type|string $type,
        ?string $altText = null,
        ?string $backgroundColor = null,
        ?bool $bold = null,
        ?string $color = null,
        ?string $content = null,
        ?bool $disableTracking = null,
        ?string $fontSize = null,
        ?string $highlight = null,
        ?string $href = null,
        ?bool $italic = null,
        ?string $src = null,
        ?bool $strikethrough = null,
        ?bool $underline = null,
        ?string $width = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        null !== $altText && $self['altText'] = $altText;
        null !== $backgroundColor && $self['backgroundColor'] = $backgroundColor;
        null !== $bold && $self['bold'] = $bold;
        null !== $color && $self['color'] = $color;
        null !== $content && $self['content'] = $content;
        null !== $disableTracking && $self['disableTracking'] = $disableTracking;
        null !== $fontSize && $self['fontSize'] = $fontSize;
        null !== $highlight && $self['highlight'] = $highlight;
        null !== $href && $self['href'] = $href;
        null !== $italic && $self['italic'] = $italic;
        null !== $src && $self['src'] = $src;
        null !== $strikethrough && $self['strikethrough'] = $strikethrough;
        null !== $underline && $self['underline'] = $underline;
        null !== $width && $self['width'] = $width;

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

    /**
     * Alternate text for an `img`.
     */
    public function withAltText(string $altText): self
    {
        $self = clone $this;
        $self['altText'] = $altText;

        return $self;
    }

    /**
     * CSS background color behind the run's text, such as `#FFF59D`. Use a hex, `rgb()`, `hsl()`, or named color. Applies to email.
     */
    public function withBackgroundColor(string $backgroundColor): self
    {
        $self = clone $this;
        $self['backgroundColor'] = $backgroundColor;

        return $self;
    }

    public function withBold(bool $bold): self
    {
        $self = clone $this;
        $self['bold'] = $bold;

        return $self;
    }

    /**
     * CSS color of the run's text.
     */
    public function withColor(string $color): self
    {
        $self = clone $this;
        $self['color'] = $color;

        return $self;
    }

    /**
     * The run's text. Required for `string` and `link`. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both.
     */
    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Turns off click tracking for a `link` or `img`.
     */
    public function withDisableTracking(bool $disableTracking): self
    {
        $self = clone $this;
        $self['disableTracking'] = $disableTracking;

        return $self;
    }

    /**
     * CSS font size of the run's text, such as `16px`.
     */
    public function withFontSize(string $fontSize): self
    {
        $self = clone $this;
        $self['fontSize'] = $fontSize;

        return $self;
    }

    /**
     * CSS background color behind the run's text.
     */
    public function withHighlight(string $highlight): self
    {
        $self = clone $this;
        $self['highlight'] = $highlight;

        return $self;
    }

    /**
     * The URL a `link` (required) or an `img` opens. Supports Handlebars, resolved the same way as `content`.
     */
    public function withHref(string $href): self
    {
        $self = clone $this;
        $self['href'] = $href;

        return $self;
    }

    public function withItalic(bool $italic): self
    {
        $self = clone $this;
        $self['italic'] = $italic;

        return $self;
    }

    /**
     * The image URL. Required for `img`.
     */
    public function withSrc(string $src): self
    {
        $self = clone $this;
        $self['src'] = $src;

        return $self;
    }

    public function withStrikethrough(bool $strikethrough): self
    {
        $self = clone $this;
        $self['strikethrough'] = $strikethrough;

        return $self;
    }

    public function withUnderline(bool $underline): self
    {
        $self = clone $this;
        $self['underline'] = $underline;

        return $self;
    }

    /**
     * CSS width for an `img`, such as `50px`.
     */
    public function withWidth(string $width): self
    {
        $self = clone $this;
        $self['width'] = $width;

        return $self;
    }
}
