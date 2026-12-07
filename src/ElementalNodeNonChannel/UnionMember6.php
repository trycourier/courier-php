<?php

declare(strict_types=1);

namespace Courier\ElementalNodeNonChannel;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\ElementalListItemNode;
use Courier\ElementalListNode\ListType;
use Courier\ElementalNodeNonChannel\UnionMember6\Type;
use Courier\LocaleItem;

/**
 * Renders an ordered (numbered) or unordered (bulleted) list. Each child is a `list-item`. Lists nest up to 5 levels deep.
 *
 * @phpstan-import-type ElementalListItemNodeShape from \Courier\ElementalListItemNode
 * @phpstan-import-type LocaleItemShape from \Courier\LocaleItem
 *
 * @phpstan-type UnionMember6Shape = array{
 *   channels?: list<string>|null,
 *   if?: string|null,
 *   loop?: string|null,
 *   ref?: string|null,
 *   elements: list<ElementalListItemNode|ElementalListItemNodeShape>,
 *   listType: ListType|value-of<ListType>,
 *   fontSize?: string|null,
 *   imgHref?: string|null,
 *   imgSrc?: string|null,
 *   lineHeight?: string|null,
 *   locales?: array<string,LocaleItem|LocaleItemShape>|null,
 *   padding?: string|null,
 *   type?: null|Type|value-of<Type>,
 * }
 */
final class UnionMember6 implements BaseModel
{
    /** @use SdkModel<UnionMember6Shape> */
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
     * The list's items.
     *
     * @var list<ElementalListItemNode> $elements
     */
    #[Required(list: ElementalListItemNode::class)]
    public array $elements;

    /**
     * Whether the list is numbered (`ordered`) or bulleted (`unordered`).
     *
     * @var value-of<ListType> $listType
     */
    #[Required('list_type', enum: ListType::class)]
    public string $listType;

    /**
     * CSS px font size for the whole list, e.g. `16px`. Email only.
     */
    #[Optional('font_size', nullable: true)]
    public ?string $fontSize;

    /**
     * A link URL for the bullet image.
     */
    #[Optional(nullable: true)]
    public ?string $imgHref;

    /**
     * The URL of an image to use as the bullet.
     */
    #[Optional(nullable: true)]
    public ?string $imgSrc;

    /**
     * CSS line height for the whole list, as a px value or a unitless multiplier, e.g. `24px` or `1.5`. Email only.
     */
    #[Optional('line_height', nullable: true)]
    public ?string $lineHeight;

    /**
     * Region specific content. See [locales docs](https://www.courier.com/docs/platform/content/elemental/locales/) for more details.
     *
     * @var array<string,LocaleItem>|null $locales
     */
    #[Optional(map: LocaleItem::class, nullable: true)]
    public ?array $locales;

    /**
     * CSS padding for the list.
     */
    #[Optional(nullable: true)]
    public ?string $padding;

    /** @var value-of<Type>|null $type */
    #[Optional(enum: Type::class)]
    public ?string $type;

    /**
     * `new UnionMember6()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UnionMember6::with(elements: ..., listType: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UnionMember6)->withElements(...)->withListType(...)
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
     * @param list<ElementalListItemNode|ElementalListItemNodeShape> $elements
     * @param ListType|value-of<ListType> $listType
     * @param list<string>|null $channels
     * @param array<string,LocaleItem|LocaleItemShape>|null $locales
     * @param Type|value-of<Type>|null $type
     */
    public static function with(
        array $elements,
        ListType|string $listType,
        ?array $channels = null,
        ?string $if = null,
        ?string $loop = null,
        ?string $ref = null,
        ?string $fontSize = null,
        ?string $imgHref = null,
        ?string $imgSrc = null,
        ?string $lineHeight = null,
        ?array $locales = null,
        ?string $padding = null,
        Type|string|null $type = null,
    ): self {
        $self = new self;

        $self['elements'] = $elements;
        $self['listType'] = $listType;

        null !== $channels && $self['channels'] = $channels;
        null !== $if && $self['if'] = $if;
        null !== $loop && $self['loop'] = $loop;
        null !== $ref && $self['ref'] = $ref;
        null !== $fontSize && $self['fontSize'] = $fontSize;
        null !== $imgHref && $self['imgHref'] = $imgHref;
        null !== $imgSrc && $self['imgSrc'] = $imgSrc;
        null !== $lineHeight && $self['lineHeight'] = $lineHeight;
        null !== $locales && $self['locales'] = $locales;
        null !== $padding && $self['padding'] = $padding;
        null !== $type && $self['type'] = $type;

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
     * The list's items.
     *
     * @param list<ElementalListItemNode|ElementalListItemNodeShape> $elements
     */
    public function withElements(array $elements): self
    {
        $self = clone $this;
        $self['elements'] = $elements;

        return $self;
    }

    /**
     * Whether the list is numbered (`ordered`) or bulleted (`unordered`).
     *
     * @param ListType|value-of<ListType> $listType
     */
    public function withListType(ListType|string $listType): self
    {
        $self = clone $this;
        $self['listType'] = $listType;

        return $self;
    }

    /**
     * CSS px font size for the whole list, e.g. `16px`. Email only.
     */
    public function withFontSize(?string $fontSize): self
    {
        $self = clone $this;
        $self['fontSize'] = $fontSize;

        return $self;
    }

    /**
     * A link URL for the bullet image.
     */
    public function withImgHref(?string $imgHref): self
    {
        $self = clone $this;
        $self['imgHref'] = $imgHref;

        return $self;
    }

    /**
     * The URL of an image to use as the bullet.
     */
    public function withImgSrc(?string $imgSrc): self
    {
        $self = clone $this;
        $self['imgSrc'] = $imgSrc;

        return $self;
    }

    /**
     * CSS line height for the whole list, as a px value or a unitless multiplier, e.g. `24px` or `1.5`. Email only.
     */
    public function withLineHeight(?string $lineHeight): self
    {
        $self = clone $this;
        $self['lineHeight'] = $lineHeight;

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
     * CSS padding for the list.
     */
    public function withPadding(?string $padding): self
    {
        $self = clone $this;
        $self['padding'] = $padding;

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
