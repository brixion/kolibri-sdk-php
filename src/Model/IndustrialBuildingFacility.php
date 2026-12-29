<?php

declare(strict_types=1);

/**
 * IndustrialBuildingFacility - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * IndustrialBuildingFacility.
 *
 *
 */
enum IndustrialBuildingFacility: string
{
    case SKYLIGHTS = 'Skylights';

    case LOADING_DOCKS = 'LoadingDocks';

    case OVERHEAD_DOORS = 'OverheadDoors';

    case POWER_FLOW = 'PowerFlow';

    case CONCRETE_FLOOR = 'ConcreteFloor';

    case SPRINKLER = 'Sprinkler';

    case HEATER = 'Heater';

    case TOILET = 'Toilet';

    case PANTRY = 'Pantry';
}
