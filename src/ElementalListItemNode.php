<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\Core\Conversion\MapOf;
use Courier\ElementalListItemNode\Type;

/**
 * One item of a list.
 *
 * @phpstan-import-type LocaleItemShape from \Courier\LocaleItem
 *
 * @phpstan-type ElementalListItemNodeShape = array{
 *   elements: list<array<string,mixed>>,
 *   type: Type|value-of<Type>,
 *   id?: string|null,
 *   backgroundColor?: string|null,
 *   borderColor?: string|null,
 *   borderSize?: string|null,
 *   if?: string|null,
 *   locales?: array<string,LocaleItem|LocaleItemShape>|null,
 *   loop?: string|null,
 *   padding?: string|null,
 * }
 */
final class ElementalListItemNode implements BaseModel
{
    /** @use SdkModel<ElementalListItemNodeShape> */
    use SdkModel;

    /**
     * The item's content: inline runs (`string`, `link` or `img`, as in a text element's `elements`), and optionally a nested `list`.
     *
     * @var list<array<string,mixed>> $elements
     */
    #[Required(list: new MapOf('mixed'))]
    public array $elements;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    #[Optional(nullable: true)]
    public ?string $id;

    #[Optional('background_color', nullable: true)]
    public ?string $backgroundColor;

    #[Optional('border_color', nullable: true)]
    public ?string $borderColor;

    #[Optional('border_size', nullable: true)]
    public ?string $borderSize;

    /**
     * A condition that decides whether the item renders.
     */
    #[Optional(nullable: true)]
    public ?string $if;

    /**
     * Region specific content. See [locales docs](https://www.courier.com/docs/platform/content/elemental/locales/) for more details.
     *
     * @var array<string,LocaleItem>|null $locales
     */
    #[Optional(map: LocaleItem::class, nullable: true)]
    public ?array $locales;

    /**
     * A data path to repeat the item for each entry of.
     */
    #[Optional(nullable: true)]
    public ?string $loop;

    #[Optional(nullable: true)]
    public ?string $padding;

    /**
     * `new ElementalListItemNode()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ElementalListItemNode::with(elements: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ElementalListItemNode)->withElements(...)->withType(...)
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
     * @param list<array<string,mixed>> $elements
     * @param Type|value-of<Type> $type
     * @param array<string,LocaleItem|LocaleItemShape>|null $locales
     */
    public static function with(
        array $elements,
        Type|string $type,
        ?string $id = null,
        ?string $backgroundColor = null,
        ?string $borderColor = null,
        ?string $borderSize = null,
        ?string $if = null,
        ?array $locales = null,
        ?string $loop = null,
        ?string $padding = null,
    ): self {
        $self = new self;

        $self['elements'] = $elements;
        $self['type'] = $type;

        null !== $id && $self['id'] = $id;
        null !== $backgroundColor && $self['backgroundColor'] = $backgroundColor;
        null !== $borderColor && $self['borderColor'] = $borderColor;
        null !== $borderSize && $self['borderSize'] = $borderSize;
        null !== $if && $self['if'] = $if;
        null !== $locales && $self['locales'] = $locales;
        null !== $loop && $self['loop'] = $loop;
        null !== $padding && $self['padding'] = $padding;

        return $self;
    }

    /**
     * The item's content: inline runs (`string`, `link` or `img`, as in a text element's `elements`), and optionally a nested `list`.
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
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withBackgroundColor(?string $backgroundColor): self
    {
        $self = clone $this;
        $self['backgroundColor'] = $backgroundColor;

        return $self;
    }

    public function withBorderColor(?string $borderColor): self
    {
        $self = clone $this;
        $self['borderColor'] = $borderColor;

        return $self;
    }

    public function withBorderSize(?string $borderSize): self
    {
        $self = clone $this;
        $self['borderSize'] = $borderSize;

        return $self;
    }

    /**
     * A condition that decides whether the item renders.
     */
    public function withIf(?string $if): self
    {
        $self = clone $this;
        $self['if'] = $if;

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
     * A data path to repeat the item for each entry of.
     */
    public function withLoop(?string $loop): self
    {
        $self = clone $this;
        $self['loop'] = $loop;

        return $self;
    }

    public function withPadding(?string $padding): self
    {
        $self = clone $this;
        $self['padding'] = $padding;

        return $self;
    }
}
