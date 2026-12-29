<?php

declare(strict_types=1);

/**
 * Amenities - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Amenities.
 *
 *
 */
enum Amenities: string
{
    case CENTRAL_HEATING = 'CentralHeating';

    case ELECTRICITY = 'Electricity';

    case WATER = 'Water';

    case ATTIC = 'Attic';

    case ELECTRIC_DOOR = 'ElectricDoor';
}
