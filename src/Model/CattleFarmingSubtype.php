<?php

declare(strict_types=1);

/**
 * CattleFarmingSubtype - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CattleFarmingSubtype.
 *
 *
 */
enum CattleFarmingSubtype: string
{
    case DAIRY_CATTLE = 'DairyCattle';

    case SUCKLER_COWS = 'SucklerCows';

    case VEAL_BULLS = 'VealBulls';

    case BREEDING_YOUNG_CATTLE = 'BreedingYoungCattle';

    case VEAL_CALVES = 'VealCalves';

    case ROSE_CALVES = 'RoseCalves';
}
