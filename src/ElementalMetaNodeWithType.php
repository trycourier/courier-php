<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;
use Courier\ElementalMetaNodeWithType\Type;

/**
 * The meta element contains information describing the notification that may  be used by a particular channel or provider. One important field is the title  field which will be used as the title for channels that support it. Unlike other elements, meta does not support `if`. For a conditional subject, use Handlebars in `title`, for example `{{#if data.isUrgent}}Urgent{{else}}Update{{/if}}`.
 *
 * @phpstan-type ElementalMetaNodeWithTypeShape = array{
 *   channels?: list<string>|null,
 *   loop?: string|null,
 *   ref?: string|null,
 *   title?: string|null,
 *   type?: null|Type|value-of<Type>,
 * }
 */
final class ElementalMetaNodeWithType implements BaseModel
{
    /** @use SdkModel<ElementalMetaNodeWithTypeShape> */
    use SdkModel;

    /** @var list<string>|null $channels */
    #[Optional(list: 'string', nullable: true)]
    public ?array $channels;

    #[Optional(nullable: true)]
    public ?string $loop;

    #[Optional(nullable: true)]
    public ?string $ref;

    /**
     * The title to be displayed by supported channels. For example, the email subject. Supports Handlebars, which is how to make it conditional.
     */
    #[Optional(nullable: true)]
    public ?string $title;

    /** @var value-of<Type>|null $type */
    #[Optional(enum: Type::class)]
    public ?string $type;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $channels
     * @param Type|value-of<Type>|null $type
     */
    public static function with(
        ?array $channels = null,
        ?string $loop = null,
        ?string $ref = null,
        ?string $title = null,
        Type|string|null $type = null,
    ): self {
        $self = new self;

        null !== $channels && $self['channels'] = $channels;
        null !== $loop && $self['loop'] = $loop;
        null !== $ref && $self['ref'] = $ref;
        null !== $title && $self['title'] = $title;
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
     * The title to be displayed by supported channels. For example, the email subject. Supports Handlebars, which is how to make it conditional.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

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
