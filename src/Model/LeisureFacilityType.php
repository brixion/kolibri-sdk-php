<?php

declare(strict_types=1);

/**
 * LeisureFacilityType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LeisureFacilityType.
 *
 *
 */
enum LeisureFacilityType: string
{
    case MINI_MARKET = 'MiniMarket';

    case ELECTRICITY = 'Electricity';

    case SEWAGE = 'Sewage';

    case CATERING = 'Catering';

    case TOILET_BUILDINGS = 'ToiletBuildings';

    case SWIMMING_POOL = 'SwimmingPool';

    case RECEPTION = 'Reception';
}
