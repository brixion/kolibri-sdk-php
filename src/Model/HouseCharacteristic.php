<?php

declare(strict_types=1);

/**
 * HouseCharacteristic - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HouseCharacteristic.
 *
 *
 */
enum HouseCharacteristic: string
{
    case DIKE_HOUSE = 'DikeHouse';

    case SPLIT_LEVEL_HOUSE = 'SplitLevelHouse';

    case DRIVE_IN_HOUSE = 'DriveInHouse';

    case SEMI_BUNGALOW = 'SemiBungalow';

    case PATIO_HOUSE = 'PatioHouse';

    case PILE_HOUSE = 'PileHouse';

    case COURTYARD_HOUSE = 'CourtyardHouse';

    case BUSINESS_SERVICE_HOUSE = 'BusinessServiceHouse';

    case WATER_HOUSE = 'WaterHouse';

    case WIND_WATER_MILL = 'WindWaterMill';

    case QUADRANT_HOUSE = 'QuadrantHouse';
}
