<?php

declare(strict_types=1);

namespace Courier\Profiles\ProfileUpdateParams;

use Courier\Core\Attributes\Optional;
use Courier\Core\Attributes\Required;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * One JSON Patch (RFC 6902) operation.
 *
 * @phpstan-type PatchShape = array{
 *   op: string, path: string, from?: string|null, value?: mixed
 * }
 */
final class Patch implements BaseModel
{
    /** @use SdkModel<PatchShape> */
    use SdkModel;

    /**
     * The operation to perform: `add`, `remove`, `replace`, `move`, `copy` or `test`.
     */
    #[Required]
    public string $op;

    /**
     * The JSON Pointer to the part of the profile to operate on, such as `/email`.
     */
    #[Required]
    public string $path;

    /**
     * The JSON Pointer to copy or move from, for `move` and `copy`.
     */
    #[Optional]
    public ?string $from;

    /**
     * The value for `add`, `replace` and `test`, as any JSON value: a string, number, boolean, object, array or null. `remove`, `move` and `copy` take no value.
     */
    #[Optional]
    public mixed $value;

    /**
     * `new Patch()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Patch::with(op: ..., path: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Patch)->withOp(...)->withPath(...)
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
     */
    public static function with(
        string $op,
        string $path,
        ?string $from = null,
        mixed $value = null
    ): self {
        $self = new self;

        $self['op'] = $op;
        $self['path'] = $path;

        null !== $from && $self['from'] = $from;
        null !== $value && $self['value'] = $value;

        return $self;
    }

    /**
     * The operation to perform: `add`, `remove`, `replace`, `move`, `copy` or `test`.
     */
    public function withOp(string $op): self
    {
        $self = clone $this;
        $self['op'] = $op;

        return $self;
    }

    /**
     * The JSON Pointer to the part of the profile to operate on, such as `/email`.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * The JSON Pointer to copy or move from, for `move` and `copy`.
     */
    public function withFrom(string $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * The value for `add`, `replace` and `test`, as any JSON value: a string, number, boolean, object, array or null. `remove`, `move` and `copy` take no value.
     */
    public function withValue(mixed $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
