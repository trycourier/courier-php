<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Attributes\Optional;
use Courier\Core\Concerns\SdkModel;
use Courier\Core\Contracts\BaseModel;

/**
 * The audience's filter: a group of rules (`operator` and `filters`), or a single condition (`operator`, `path` and `value`).
 *
 * @phpstan-import-type FilterValueVariants from \Courier\FilterValue
 * @phpstan-import-type FilterValueShape from \Courier\FilterValue
 *
 * @phpstan-type AudienceFilterConfigShape = array{
 *   filters?: list<mixed>|null,
 *   operator?: string|null,
 *   path?: string|null,
 *   value?: FilterValueShape|null,
 * }
 */
final class AudienceFilterConfig implements BaseModel
{
    /** @use SdkModel<AudienceFilterConfigShape> */
    use SdkModel;

    /**
     * Array of filter rules (single conditions or nested groups). Used for a group.
     *
     * @var list<mixed>|null $filters
     */
    #[Optional(list: FilterConfig::class)]
    public ?array $filters;

    /**
     * For a group, the logical operator (AND/OR) combining the rules in `filters`. Required when `filters` contains more than one rule. If omitted, the top-level `operator` field on the request is used instead. For a single condition, a comparison operator such as `EQ` or `GT`.
     */
    #[Optional]
    public ?string $operator;

    /**
     * The attribute path from the user profile to filter on. Used for a single condition.
     */
    #[Optional]
    public ?string $path;

    /**
     * The value to compare against: a string, number or boolean. Send numbers and booleans as JSON numbers and booleans, because `EQ` compares types too, so `"true"` doesn't match `true`. Required for single filter conditions, not used for nested filter groups.
     *
     * @var FilterValueVariants|null $value
     */
    #[Optional]
    public string|float|bool|null $value;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<mixed>|null $filters
     * @param FilterValueShape|null $value
     */
    public static function with(
        ?array $filters = null,
        ?string $operator = null,
        ?string $path = null,
        string|float|bool|null $value = null,
    ): self {
        $self = new self;

        null !== $filters && $self['filters'] = $filters;
        null !== $operator && $self['operator'] = $operator;
        null !== $path && $self['path'] = $path;
        null !== $value && $self['value'] = $value;

        return $self;
    }

    /**
     * Array of filter rules (single conditions or nested groups). Used for a group.
     *
     * @param list<mixed> $filters
     */
    public function withFilters(array $filters): self
    {
        $self = clone $this;
        $self['filters'] = $filters;

        return $self;
    }

    /**
     * For a group, the logical operator (AND/OR) combining the rules in `filters`. Required when `filters` contains more than one rule. If omitted, the top-level `operator` field on the request is used instead. For a single condition, a comparison operator such as `EQ` or `GT`.
     */
    public function withOperator(string $operator): self
    {
        $self = clone $this;
        $self['operator'] = $operator;

        return $self;
    }

    /**
     * The attribute path from the user profile to filter on. Used for a single condition.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * The value to compare against: a string, number or boolean. Send numbers and booleans as JSON numbers and booleans, because `EQ` compares types too, so `"true"` doesn't match `true`. Required for single filter conditions, not used for nested filter groups.
     *
     * @param FilterValueShape $value
     */
    public function withValue(string|float|bool $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
