<?php

declare(strict_types=1);

/**
 * ConstructionOption - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ConstructionOption.
 *
 *
 */
enum ConstructionOption: string
{
    case PRODUCTION_HALL = 'ProductionHall';

    case OFFICE = 'Office';

    case HOTEL_RESTAURANT_CAFE = 'HotelRestaurantCafe';

    case RETAIL_SPACE = 'RetailSpace';

    case COMMERCIAL_OTHERS = 'CommercialOthers';
}
