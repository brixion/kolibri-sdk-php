<?php

declare(strict_types=1);

/**
 * BathroomFacility - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BathroomFacility.
 *
 *
 */
enum BathroomFacility: string
{
    case BATH = 'Bath';

    case HALF_BATH = 'HalfBath';

    case TOILET = 'Toilet';

    case SHOWER = 'Shower';

    case URINAL = 'Urinal';

    case BIDET = 'Bidet';

    case STEAM_CABIN = 'SteamCabin';

    case JACUZZI = 'Jacuzzi';

    case DOUBLE_SINK = 'DoubleSink';

    case SINK = 'Sink';

    case WASHBASIN_FURNITURE = 'WashbasinFurniture';

    case WALK_IN_SHOWER = 'WalkInShower';

    case UNDERFLOOR_HEATING = 'UnderfloorHeating';

    case WHIRLPOOL = 'Whirlpool';

    case WASHING_MACHINE_CONNECTION = 'WashingMachineConnection';

    case SAUNA = 'Sauna';
}
