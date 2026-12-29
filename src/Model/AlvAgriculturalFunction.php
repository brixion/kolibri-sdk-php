<?php

declare(strict_types=1);

/**
 * AlvAgriculturalFunction - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AlvAgriculturalFunction.
 *
 *
 */
enum AlvAgriculturalFunction: string
{
    case ARABLE_FARM = 'ArableFarm';

    case TREE_NURSERY = 'TreeNursery';

    case MUSHROOM_CULTIVATION_COMPANY = 'MushroomCultivationCompany';

    case FRUIT_GROWING_COMPANY = 'FruitGrowingCompany';

    case GOAT_BUSINESS = 'GoatBusiness';

    case GREENHOUSE_HORTICULTURE_COMPANY = 'GreenhouseHorticultureCompany';

    case YOUNG_STOCK_BREEDING_COMPANY = 'YoungStockBreedingCompany';

    case LAYING_HENS_COMPANY = 'LayingHensCompany';

    case MANEGE_OR_PENSION_STORAGE = 'ManegeOrPensionStorage';

    case DAIRY_FARM = 'DairyFarm';

    case HORSE_FARMING = 'HorseFarming';

    case EEL_FARM = 'EelFarm';

    case SHEEP_BUSINESS = 'SheepBusiness';

    case FISH_FARM = 'FishFarm';

    case VEAL_CALF_HOLDING = 'VealCalfHolding';

    case BROILER_FARM = 'BroilerFarm';

    case BEEF_BULL_COMPANY = 'BeefBullCompany';

    case FATTENING_COMPANY = 'FatteningCompany';

    case OPEN_FIELD_HORTICULTURE_COMPANY = 'OpenFieldHorticultureCompany';

    case WORM_NURSERY = 'WormNursery';

    case SOW_COMPANY = 'SowCompany';

    case SOWS_AND_FATTENING_COMPANY = 'SowsAndFatteningCompany';

    case SUCKLER_COWS = 'SucklerCows';

    case OTHER_AGRICULTURAL = 'OtherAgricultural';

    case TURKEYS_GEESE_DUCKS_OSTRICHES = 'TurkeysGeeseDucksOstriches';
}
