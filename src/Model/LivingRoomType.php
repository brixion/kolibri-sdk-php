<?php

declare(strict_types=1);

/**
 * LivingRoomType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LivingRoomType.
 *
 *
 */
enum LivingRoomType: string
{
    case LIVING_ROOM = 'LivingRoom';

    case T_ROOM = 'TRoom';

    case Z_ROOM = 'ZRoom';

    case U_ROOM = 'URoom';

    case L_ROOM = 'LRoom';

    case ROOM_EN_SUITE = 'RoomEnSuite';

    case FORMER_ROOM_EN_SUITE = 'FormerRoomEnSuite';

    case SUN_ROOM = 'SunRoom';

    case GARDEN_ROOM = 'GardenRoom';

    case CONSERVATORY = 'Conservatory';

    case STUDY = 'Study';

    case OFFICE = 'Office';
}
