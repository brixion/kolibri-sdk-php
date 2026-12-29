<?php

declare(strict_types=1);

/**
 * FloorType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * FloorType.
 *
 *
 */
enum FloorType: string
{
    case GROUND_FLOOR = 'GroundFloor';

    case BASEMENT = 'Basement';

    case FLOOR = 'Floor';

    case ATTIC = 'Attic';

    case TOP_FLOOR = 'TopFloor';
}
