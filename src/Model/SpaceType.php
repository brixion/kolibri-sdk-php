<?php

declare(strict_types=1);

/**
 * SpaceType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SpaceType.
 *
 *
 */
enum SpaceType: string
{
    case KITCHEN = 'Kitchen';

    case BATHROOM = 'Bathroom';

    case BALCONY = 'Balcony';

    case ROOF_TERRACE = 'RoofTerrace';

    case BEDROOM = 'Bedroom';

    case LIVING_ROOM = 'LivingRoom';

    case UTILITY_ROOM = 'UtilityRoom';

    case SHOWER = 'Shower';

    case TOILET = 'Toilet';

    case CORRIDOR = 'Corridor';

    case ENCLOSED_PORCH = 'EnclosedPorch';

    case HALL = 'Hall';

    case BOILER_ROOM = 'BoilerRoom';

    case STORE_ROOM = 'StoreRoom';

    case STORAGE = 'Storage';

    case DORMER = 'Dormer';

    case LOGGIA = 'Loggia';

    case VESTIBULE = 'Vestibule';

    case LAUNDRY_ROOM = 'LaundryRoom';

    case CONSERVATORY = 'Conservatory';
}
