<?php

declare(strict_types=1);

namespace Courier\ElementalListNode;

/**
 * Whether the list is numbered (`ordered`) or bulleted (`unordered`).
 */
enum ListType: string
{
    case ORDERED = 'ordered';

    case UNORDERED = 'unordered';
}
