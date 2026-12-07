<?php

declare(strict_types=1);

namespace Courier\ElementalTextContent;

enum Type: string
{
    case STRING = 'string';

    case LINK = 'link';

    case IMG = 'img';
}
