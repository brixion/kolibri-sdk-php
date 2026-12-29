<?php

declare(strict_types=1);

/**
 * LandPropertySubType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LandPropertySubType.
 *
 *
 */
enum LandPropertySubType: string
{
    case COMMERCIAL = 'Commercial';

    case INDUSTRIAL = 'Industrial';

    case MIXED_USE = 'MixedUse';

    case FORESTLAND = 'Forestland';

    case LAND_BY_WATER = 'LandByWater';

    case LAND_WITHOUT_PURPOSE = 'LandWithoutPurpose';

    case PROFIT_YIELDING_LAND = 'ProfitYieldingLand';

    case RESIDENTIAL_LAND = 'ResidentialLand';

    case SOCIAL_LAND = 'SocialLand';

    case TRANSPORTATION_LAND = 'TransportationLand';
}
