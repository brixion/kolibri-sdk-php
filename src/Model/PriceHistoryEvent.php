<?php

declare(strict_types=1);

/**
 * PriceHistoryEvent - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PriceHistoryEvent.
 *
 *
 */
enum PriceHistoryEvent: string
{
    case REGISTERED = 'Registered';

    case CHANGED = 'Changed';
}
