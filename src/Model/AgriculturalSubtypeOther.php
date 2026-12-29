<?php

declare(strict_types=1);

/**
 * AgriculturalSubtypeOther - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgriculturalSubtypeOther.
 *
 *
 */
enum AgriculturalSubtypeOther: string
{
    case SHEEP_FARM = 'SheepFarm';

    case GOAT_FARM = 'GoatFarm';

    case WORMS_FARM = 'WormsFarm';

    case EEL_FARM = 'EelFarm';

    case OTHER = 'Other';

    case FISHERY = 'Fishery';

    case LOT = 'Lot';
}
