<?php

declare(strict_types=1);

/**
 * GardenType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GardenType.
 *
 *
 */
enum GardenType: string
{
    case BACK_GARDEN = 'BackGarden';

    case FRONT_GARDEN = 'FrontGarden';

    case SIDE_GARDEN = 'SideGarden';

    case SURROUNDING_GARDEN = 'SurroundingGarden';

    case PATIO_ATRIUM = 'PatioAtrium';

    case PLACE = 'Place';

    case SUN_TERRACE = 'SunTerrace';

    case ENCLOSED_YARD = 'EnclosedYard';
}
