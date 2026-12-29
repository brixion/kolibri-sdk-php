<?php

declare(strict_types=1);

/**
 * TypePART - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypePART.
 *
 *
 */
enum TypePART: string
{
    case APARTMENT = 'Apartment';

    case BUILDING_GROUND = 'BuildingGround';

    case OTHER = 'Other';

    case PARKING = 'Parking';

    case SUMMER_COTTAGE = 'SummerCottage';

    case RESIDENTIAL_BUILDING = 'ResidentialBuilding';
}
