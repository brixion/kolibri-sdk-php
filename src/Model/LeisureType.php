<?php

declare(strict_types=1);

/**
 * LeisureType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LeisureType.
 *
 *
 */
enum LeisureType: string
{
    case CAMPING = 'Camping';

    case BUNGALOW_PARK = 'BungalowPark';

    case DAY_RECRIATION = 'DayRecriation';

    case WELLNESS = 'Wellness';

    case OTHER = 'Other';
}
