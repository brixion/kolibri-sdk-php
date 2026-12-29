<?php

declare(strict_types=1);

/**
 * RestaurantHospitalitySectorType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RestaurantHospitalitySectorType.
 *
 *
 */
enum RestaurantHospitalitySectorType: string
{
    case CONGRESS_HALL = 'CongressHall';

    case RESTAURANT_PARTY_CENTER = 'RestaurantPartyCenter';

    case PANCAKE_HOUSE = 'PancakeHouse';

    case CHINESE_INDIAN_RESTAURANT = 'ChineseIndianRestaurant';

    case LUXURY_RESTAURANT = 'LuxuryRestaurant';

    case CAFE_RESTAURANT = 'CafeRestaurant';

    case ROADHOUSE = 'Roadhouse';

    case RESTAURANT = 'Restaurant';
}
