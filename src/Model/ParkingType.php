<?php

declare(strict_types=1);

/**
 * ParkingType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ParkingType.
 *
 *
 */
enum ParkingType: string
{
    case GARAGE = 'Garage';

    case INDOOR_GARAGE = 'IndoorGarage';

    case PARKING_CELLAR = 'ParkingCellar';

    case PARKING_SPACE = 'ParkingSpace';
}
