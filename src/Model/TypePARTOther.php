<?php

declare(strict_types=1);

/**
 * TypePARTOther - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypePARTOther.
 *
 *
 */
enum TypePARTOther: string
{
    case STORAGE = 'Storage';

    case BERTH = 'Berth';

    case MOBILE_HOUSE_PLACE = 'MobileHousePlace';

    case CARAVAN_PLACE = 'CaravanPlace';

    case HOME_STORE = 'HomeStore';

    case BOTTOM = 'Bottom';

    case STORAGE_SPACE = 'StorageSpace';

    case PARKING_SPACE = 'ParkingSpace';

    case GARAGE = 'Garage';
}
