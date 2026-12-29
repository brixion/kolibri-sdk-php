<?php

declare(strict_types=1);

/**
 * PoultryHousingType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PoultryHousingType.
 *
 *
 */
enum PoultryHousingType: string
{
    case CAGE_HOUSING = 'CageHousing';

    case TRADITIONAL_HOUSING = 'TraditionalHousing';

    case OTHER = 'Other';
}
