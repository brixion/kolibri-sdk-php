<?php

declare(strict_types=1);

/**
 * InvestmentType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InvestmentType.
 *
 *
 */
enum InvestmentType: string
{
    case RETAIL = 'Retail';

    case OFFICE = 'Office';

    case BUSINESS = 'Business';

    case HOTEL_RESTAURANT_CAFE = 'HotelRestaurantCafe';

    case LEISURE = 'Leisure';

    case SOCIAL_PROPERTY = 'SocialProperty';

    case RESIDENTIAL = 'Residential';

    case LOT = 'Lot';

    case LOOSE_SOIL = 'LooseSoil';

    case OUTDOOR_AREA = 'OutdoorArea';

    case AGRICULTURAL = 'Agricultural';

    case OTHER = 'Other';
}
