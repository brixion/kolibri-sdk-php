<?php

declare(strict_types=1);

/**
 * GroundUsage - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GroundUsage.
 *
 *
 */
enum GroundUsage: string
{
    case ASPARAGUS = 'Asparagus';

    case FORESTLAND = 'Forestland';

    case AGRICULTURAL_FARMLAND = 'AgriculturalFarmland';

    case FRUIT = 'Fruit';

    case GRASSLAND = 'Grassland';

    case NURSERY = 'Nursery';

    case HORTICULTURE = 'Horticulture';
}
