<?php

declare(strict_types=1);

/**
 * PoultryFarmingSubtype - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PoultryFarmingSubtype.
 *
 *
 */
enum PoultryFarmingSubtype: string
{
    case HENS = 'Hens';

    case BROILERS = 'Broilers';

    case BREEDING_HENS = 'BreedingHens';

    case BREEDING_BROILER = 'BreedingBroiler';

    case TURKEYS_GEESE_DUCKS_OSTRICHES = 'TurkeysGeeseDucksOstriches';
}
