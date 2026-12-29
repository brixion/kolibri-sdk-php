<?php

declare(strict_types=1);

/**
 * HorticulturalCompanyType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HorticulturalCompanyType.
 *
 *
 */
enum HorticulturalCompanyType: string
{
    case GREENHOUSE = 'Greenhouse';

    case GROUND = 'Ground';

    case FRUIT_GROWING = 'FruitGrowing';

    case MUSHROOM_CULTIVATION = 'MushroomCultivation';

    case TREE_NURSERY = 'TreeNursery';

    case FLOWER_BULBS = 'FlowerBulbs';

    case GREENHOUSE_HORTICULTURE = 'GreenhouseHorticulture';
}
