<?php

declare(strict_types=1);

namespace Courier\Notifications\NotificationLocalePutRequest;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\Core\Conversion\MapOf;

/**
 * One element's translated fields. Send the element's `id` and only the fields its type localizes, never `type` or other structural fields, which the default content already sets. A text element localizes `content` and `elements`. An action localizes `content` and `href`. An image localizes `href` and `src`. A meta element localizes `title`. A channel localizes `elements` and `raw`. Quote and html elements localize `content`. Columns, column and list elements localize `elements`. A list item localizes `content` and `elements`. Group, divider, jsonnet, partial and comment elements can't be localized.
 *
 * @phpstan-type ElementShape = array{
 *   id: string,
 *   content?: string|null,
 *   elements?: list<array<string,mixed>>|null,
 *   href?: string|null,
 *   raw?: array<string,mixed>|null,
 *   src?: string|null,
 *   title?: string|null,
 * }
 */
final class Element implements BaseModel
{
    /** @use SdkModel<ElementShape> */
    use SdkModel;

    /**
     * Target element ID.
     */
    #[Required]
    public string $id;

    /**
     * Localized text.
     */
    #[Optional]
    public ?string $content;

    /**
     * Localized child elements.
     *
     * @var list<array<string,mixed>>|null $elements
     */
    #[Optional(list: new MapOf('mixed'))]
    public ?array $elements;

    /**
     * Localized link.
     */
    #[Optional]
    public ?string $href;

    /**
     * Localized raw channel content.
     *
     * @var array<string,mixed>|null $raw
     */
    #[Optional(map: 'mixed')]
    public ?array $raw;

    /**
     * Localized image source.
     */
    #[Optional]
    public ?string $src;

    /**
     * Localized title, for a meta element.
     */
    #[Optional]
    public ?string $title;

    /**
     * `new Element()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Element::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Element)->withID(...)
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
     * @param list<array<string,mixed>>|null $elements
     * @param array<string,mixed>|null $raw
     */
    public static function with(
        string $id,
        ?string $content = null,
        ?array $elements = null,
        ?string $href = null,
        ?array $raw = null,
        ?string $src = null,
        ?string $title = null,
    ): self {
        $self = new self;

        $self['id'] = $id;

        null !== $content && $self['content'] = $content;
        null !== $elements && $self['elements'] = $elements;
        null !== $href && $self['href'] = $href;
        null !== $raw && $self['raw'] = $raw;
        null !== $src && $self['src'] = $src;
        null !== $title && $self['title'] = $title;

        return $self;
    }

    /**
     * Target element ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Localized text.
     */
    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Localized child elements.
     *
     * @param list<array<string,mixed>> $elements
     */
    public function withElements(array $elements): self
    {
        $self = clone $this;
        $self['elements'] = $elements;

        return $self;
    }

    /**
     * Localized link.
     */
    public function withHref(string $href): self
    {
        $self = clone $this;
        $self['href'] = $href;

        return $self;
    }

    /**
     * Localized raw channel content.
     *
     * @param array<string,mixed> $raw
     */
    public function withRaw(array $raw): self
    {
        $self = clone $this;
        $self['raw'] = $raw;

        return $self;
    }

    /**
     * Localized image source.
     */
    public function withSrc(string $src): self
    {
        $self = clone $this;
        $self['src'] = $src;

        return $self;
    }

    /**
     * Localized title, for a meta element.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
