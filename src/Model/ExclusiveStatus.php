<?php

declare(strict_types=1);

/**
 * ExclusiveStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ExclusiveStatus.
 *
 *
 */
enum ExclusiveStatus: string
{
    case EXCLUSIVE = 'Exclusive';

    case NON_EXCLUSIVE = 'NonExclusive';
}
