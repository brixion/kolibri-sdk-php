<?php

declare(strict_types=1);

/**
 * Orientation - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Orientation.
 *
 *
 */
enum Orientation: string
{
    case NORTH = 'North';

    case NORTH_EAST = 'NorthEast';

    case EAST = 'East';

    case SOUTH_EAST = 'SouthEast';

    case SOUTH = 'South';

    case SOUTH_WEST = 'SouthWest';

    case WEST = 'West';

    case NORTH_WEST = 'NorthWest';
}
