<?php

declare(strict_types=1);

namespace Courier\Bulk\InboundBulkMessage;

use Courier\Core\Concerns\SdkUnion;
use Courier\Core\Conversion\Contracts\Converter;
use Courier\Core\Conversion\Contracts\ConverterSource;
use Courier\ElementalContent;
use Courier\ElementalContentSugar;

/**
 * Ignored. To send Elemental content, put it in `message.content` instead of setting `event`.
 *
 * @deprecated
 *
 * @phpstan-import-type ElementalContentSugarShape from \Courier\ElementalContentSugar
 * @phpstan-import-type ElementalContentShape from \Courier\ElementalContent
 *
 * @phpstan-type ContentVariants = ElementalContentSugar|ElementalContent
 * @phpstan-type ContentShape = ContentVariants|ElementalContentSugarShape|ElementalContentShape
 */
final class Content implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [ElementalContentSugar::class, ElementalContent::class];
    }
}
