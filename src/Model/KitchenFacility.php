<?php

declare(strict_types=1);

/**
 * KitchenFacility - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * KitchenFacility.
 *
 *
 */
enum KitchenFacility: string
{
    case BUILT_IN_EQUIPMENT = 'BuiltInEquipment';

    case COOKING_ISLAND = 'CookingIsland';

    case RINSE_ISLAND = 'RinseIsland';
}
