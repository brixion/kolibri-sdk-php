<?php

declare(strict_types=1);

/**
 * AlvBuildingPlotDestination - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AlvBuildingPlotDestination.
 *
 *
 */
enum AlvBuildingPlotDestination: string
{
    case ARABLE_FARM = 'ArableFarm';

    case TREE_NURSERY = 'TreeNursery';

    case MUSHROOM_CULTIVATION_COMPANY = 'MushroomCultivationCompany';

    case GOAT_BUSINESS = 'GoatBusiness';

    case GREENHOUSE_HORTICULTURE_COMPANY = 'GreenhouseHorticultureCompany';

    case MANEGE_OR_PENSION_STORAGE = 'ManegeOrPensionStorage';

    case DAIRY_FARM = 'DairyFarm';

    case HORSE_FARMING = 'HorseFarming';

    case SHEEP_BUSINESS = 'SheepBusiness';

    case PIG_FARMING = 'PigFarming';

    case VEAL_CALF_HOLDING = 'VealCalfHolding';

    case BEEF_BULL_COMPANY = 'BeefBullCompany';

    case OPEN_GROUND_HORTICULTURE = 'OpenGroundHorticulture';

    case OTHER = 'Other';
}
