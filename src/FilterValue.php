<?php

declare(strict_types=1);

namespace Courier;

use Courier\Core\Concerns\SdkUnion;
use Courier\Core\Conversion\Contracts\Converter;
use Courier\Core\Conversion\Contracts\ConverterSource;

/**
 * The value to compare against: a string, number or boolean. Send numbers and booleans as JSON numbers and booleans, because `EQ` compares types too, so `"true"` doesn't match `true`. Required for single filter conditions, not used for nested filter groups.
 *
 * @phpstan-type FilterValueVariants = string|float|bool
 * @phpstan-type FilterValueShape = FilterValueVariants
 */
final class FilterValue implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['string', 'float', 'bool'];
    }
}
