<?php

declare(strict_types=1);

namespace Courier\ElementalTextNode;

/**
 * Text alignment.
 */
enum Align: string
{
    case LEFT = 'left';

    case CENTER = 'center';

    case RIGHT = 'right';

    case FULL = 'full';
}
