<?php

declare(strict_types=1);

/**
 * PigCompanyType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PigCompanyType.
 *
 *
 */
enum PigCompanyType: string
{
    case SOWS = 'Sows';

    case MEAT = 'Meat';

    case SOWS_AND_MEAT = 'SowsAndMeat';

    case BREEDING = 'Breeding';
}
