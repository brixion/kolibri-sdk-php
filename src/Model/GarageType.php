<?php

declare(strict_types=1);

/**
 * GarageType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GarageType.
 *
 *
 */
enum GarageType: string
{
    case NO_GARAGE = 'NoGarage';

    case ATTACHED_STONE = 'AttachedStone';

    case ATTACHED_WOOD = 'AttachedWood';

    case DETACHED_STONE = 'DetachedStone';

    case DETACHED_WOOD = 'DetachedWood';

    case INDOOR = 'Indoor';

    case GARAGE_BOX = 'GarageBox';

    case UNDERGROUND_PARKING = 'UndergroundParking';

    case OPTION_FOR_GARAGE = 'OptionForGarage';

    case CAR_PORT = 'CarPort';

    case PARKING_SPACE = 'ParkingSpace';

    case GARAGE_WITH_CAR_PORT = 'GarageWithCarPort';

    case GARAGE = 'Garage';

    case PARKING_FEE = 'ParkingFee';

    case NO_PARKING = 'NoParking';

    case FREE_PARKING = 'FreeParking';
}
