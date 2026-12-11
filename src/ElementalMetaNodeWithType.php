<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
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
 *   type: Type|value-of<Type>,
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
     * The title to be displayed by supported channels. For example, the email subject. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both, which is how to make the title conditional.
     */
    #[Optional(nullable: true)]
    public ?string $title;

    /** @var value-of<Type> $type */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new ElementalMetaNodeWithType()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ElementalMetaNodeWithType::with(type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ElementalMetaNodeWithType)->withType(...)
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
     */
    public static function with(
        Type|string $type,
        ?array $channels = null,
        ?string $loop = null,
        ?string $ref = null,
        ?string $title = null,
    ): self {
        $self = new self;

        $self['type'] = $type;

        null !== $channels && $self['channels'] = $channels;
        null !== $loop && $self['loop'] = $loop;
        null !== $ref && $self['ref'] = $ref;
        null !== $title && $self['title'] = $title;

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
     * The title to be displayed by supported channels. For example, the email subject. Supports Handlebars. How a variable resolves depends on the content's `scope`. Under `strict`, which every notification template uses, write `{{data.name}}`, `{{profile.email}}`, `{{tenant.name}}`, or `{{$.item.name}}` inside a `loop`, because a bare `{{name}}` renders as an empty string. Under `default`, which inline `message.content` and tenant templates use when `scope` is left out, `{{name}}` reads the send's `data` and `{{data.name}}` renders as an empty string. Block helpers such as `{{#if ...}}` and partials work under both, which is how to make the title conditional.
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
