<?php

declare(strict_types=1);

/**
 * Facility - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Facility.
 *
 *
 */
enum Facility: string
{
    case INSTALLATION_FIXTURES = 'InstallationFixtures';

    case ELEVATORS = 'Elevators';

    case OPENABLE_WINDOWS = 'OpenableWindows';

    case FLEX_SPOTS = 'FlexSpots';

    case CABLE_DUCT = 'CableDuct';

    case SYSTEM_CEILING = 'SystemCeiling';

    case TOILET = 'Toilet';

    case PANTRY = 'Pantry';

    case HEATING = 'Heating';

    case ROOM_LAYOUT = 'RoomLayout';
}
