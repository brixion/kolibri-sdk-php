<?php

declare(strict_types=1);

/**
 * TypeAlv - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeAlv.
 *
 *
 */
enum TypeAlv: string
{
    case PREMISES = 'Premises';

    case CATTLE_FARMING = 'CattleFarming';

    case LISTING = 'Listing';

    case MEAT_CALVES = 'MeatCalves';

    case HORTICULTURAL_COMPANY = 'HorticulturalCompany';

    case PIG_FARM = 'PigFarm';

    case POULTRY_FARM = 'PoultryFarm';

    case OTHER = 'Other';

    case DAIRY_FARMING = 'DairyFarming';

    case LOOSE_SOIL = 'LooseSoil';

    case TILLAGE_FARM = 'TillageFarm';

    case HORSE_FARM = 'HorseFarm';
}
