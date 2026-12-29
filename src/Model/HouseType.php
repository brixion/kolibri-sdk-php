<?php

declare(strict_types=1);

/**
 * HouseType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HouseType.
 *
 *
 */
enum HouseType: string
{
    case DETACHED_HOUSE = 'DetachedHouse';

    case LINKED_HOUSE = 'LinkedHouse';

    case SEMI_DETACHED_HOUSE_ONE_ROOF = 'SemiDetachedHouseOneRoof';

    case ROW_HOUSE_MIDDLE = 'RowHouseMiddle';

    case ROW_HOUSE_CORNER = 'RowHouseCorner';

    case ROW_HOUSE_END = 'RowHouseEnd';

    case SEMI_DETACHED_HOUSE = 'SemiDetachedHouse';

    case SEMI_DETACHED_LINKED_HOUSE_ONE_ROOF = 'SemiDetachedLinkedHouseOneRoof';

    case OFFSET_HOUSE = 'OffsetHouse';
}
