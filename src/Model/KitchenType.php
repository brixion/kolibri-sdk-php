<?php

declare(strict_types=1);

/**
 * KitchenType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * KitchenType.
 *
 *
 */
enum KitchenType: string
{
    case OPEN = 'Open';

    case DINING = 'Dining';

    case APPLIANCES = 'Appliances';

    case CLOSED = 'Closed';

    case SEMI_OPEN = 'SemiOpen';
}
