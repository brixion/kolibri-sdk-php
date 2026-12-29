<?php

declare(strict_types=1);

/**
 * Peculiarity - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Peculiarity.
 *
 *
 */
enum Peculiarity: string
{
    case MONUMENTAL_BUILDING = 'MonumentalBuilding';

    case MONUMENT = 'Monument';

    case PADDED = 'Padded';

    case PARTIALLY_FURNISHED = 'PartiallyFurnished';

    case PARTIALLY_LEASED = 'PartiallyLeased';

    case FURNISHED = 'Furnished';

    case DOUBLE_OCCUPANCY_POSSIBLE = 'DoubleOccupancyPossible';

    case DOUBLE_OCCUPANCY_AVAILABLE = 'DoubleOccupancyAvailable';

    case PROTECTED_TOWN_OR_VILLAGE_CONSERVATION = 'ProtectedTownOrVillageConservation';

    case ACCESSIBLE_FOR_THE_ELDERLY = 'AccessibleForTheElderly';

    case ACCESSIBLE_TO_DISABLED_PEOPLE = 'AccessibleToDisabledPeople';

    case NEEDS_RENOVATION = 'NeedsRenovation';

    case DEMOLITION_HOUSE = 'DemolitionHouse';

    case HERITAGE = 'Heritage';
}
