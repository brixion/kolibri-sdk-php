<?php

declare(strict_types=1);

/**
 * HouseSort - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HouseSort.
 *
 *
 */
enum HouseSort: string
{
    case SINGLE_FAMILY_HOUSE = 'SingleFamilyHouse';

    case MANSION = 'Mansion';

    case VILLA = 'Villa';

    case COUNTRY_HOUSE = 'CountryHouse';

    case BUNGALOW = 'Bungalow';

    case RESIDENTIAL_FARM = 'ResidentialFarm';

    case CANAL_HOUSE = 'CanalHouse';

    case HOUSE_BOAT = 'HouseBoat';

    case MOBILE_HOME = 'MobileHome';

    case GIPSY_CART = 'GipsyCart';
}
