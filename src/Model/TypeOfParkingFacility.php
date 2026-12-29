<?php

declare(strict_types=1);

/**
 * TypeOfParkingFacility - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeOfParkingFacility.
 *
 *
 */
enum TypeOfParkingFacility: string
{
    case PUBLIC_PARKING = 'PublicParking';

    case PAID_PARKING = 'PaidParking';

    case CAR_PARK = 'CarPark';

    case PERMIT_PARKING = 'PermitParking';

    case ON_OWN_TERRAIN = 'OnOwnTerrain';

    case ON_CLOSED_GROUND = 'OnClosedGround';
}
