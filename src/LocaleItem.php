<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\Core\Conversion\MapOf;

/**
 * One element's content for one locale. Set the fields of the element being localized: `content` for text, quote and html, `title` for meta, `href` and `src` for action and image, and `elements` or `raw` for channel, list and list-item. Handlebars in these overrides resolves the same way as in the underlying field, following the content's `scope`.
 *
 * @phpstan-type LocaleItemShape = array{
 *   content?: string|null,
 *   elements?: list<array<string,mixed>>|null,
 *   href?: string|null,
 *   raw?: array<string,mixed>|null,
 *   src?: string|null,
 *   title?: string|null,
 * }
 */
final class LocaleItem implements BaseModel
{
    /** @use SdkModel<LocaleItemShape> */
    use SdkModel;

    #[Optional(nullable: true)]
    public ?string $content;

    /**
     * The elements to render for this locale instead of the element's own.
     *
     * @var list<array<string,mixed>>|null $elements
     */
    #[Optional(list: new MapOf('mixed'), nullable: true)]
    public ?array $elements;

    #[Optional(nullable: true)]
    public ?string $href;

    /**
     * Raw provider content for this locale instead of the channel's own.
     *
     * @var array<string,mixed>|null $raw
     */
    #[Optional(map: 'mixed', nullable: true)]
    public ?array $raw;

    #[Optional(nullable: true)]
    public ?string $src;

    #[Optional(nullable: true)]
    public ?string $title;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<array<string,mixed>>|null $elements
     * @param array<string,mixed>|null $raw
     */
    public static function with(
        ?string $content = null,
        ?array $elements = null,
        ?string $href = null,
        ?array $raw = null,
        ?string $src = null,
        ?string $title = null,
    ): self {
        $self = new self;

        null !== $content && $self['content'] = $content;
        null !== $elements && $self['elements'] = $elements;
        null !== $href && $self['href'] = $href;
        null !== $raw && $self['raw'] = $raw;
        null !== $src && $self['src'] = $src;
        null !== $title && $self['title'] = $title;

        return $self;
    }

    public function withContent(?string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * The elements to render for this locale instead of the element's own.
     *
     * @param list<array<string,mixed>>|null $elements
     */
    public function withElements(?array $elements): self
    {
        $self = clone $this;
        $self['elements'] = $elements;

        return $self;
    }

    public function withHref(?string $href): self
    {
        $self = clone $this;
        $self['href'] = $href;

        return $self;
    }

    /**
     * Raw provider content for this locale instead of the channel's own.
     *
     * @param array<string,mixed>|null $raw
     */
    public function withRaw(?array $raw): self
    {
        $self = clone $this;
        $self['raw'] = $raw;

        return $self;
    }

    public function withSrc(?string $src): self
    {
        $self = clone $this;
        $self['src'] = $src;

        return $self;
    }

    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
