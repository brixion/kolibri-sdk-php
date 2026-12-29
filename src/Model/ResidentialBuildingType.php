<?php

declare(strict_types=1);

/**
 * ResidentialBuildingType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ResidentialBuildingType.
 *
 *
 */
enum ResidentialBuildingType: string
{
    case APARTMENT = 'Apartment';

    case HOUSE = 'House';

    case APARTMENT_COMPLEX = 'ApartmentComplex';

    case OTHER = 'Other';
}
