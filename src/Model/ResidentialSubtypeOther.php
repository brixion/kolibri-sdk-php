<?php

declare(strict_types=1);

/**
 * ResidentialSubtypeOther - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ResidentialSubtypeOther.
 *
 *
 */
enum ResidentialSubtypeOther: string
{
    case STORE_ROOM = 'StoreRoom';

    case BERTH = 'Berth';

    case MOBILE_HOME_PITCH = 'MobileHomePitch';

    case GYPSY_CART_PITCH = 'GypsyCartPitch';

    case RESIDENTIAL_SHOP_PREMISES = 'ResidentialShopPremises';

    case LOWER_SECTION = 'LowerSection';

    case STORAGE_SPACE = 'StorageSpace';

    case PARKING_SPACE = 'ParkingSpace';

    case GARAGE = 'Garage';
}
