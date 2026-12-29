<?php

declare(strict_types=1);

/**
 * HotelHospitalitySectorType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HotelHospitalitySectorType.
 *
 *
 */
enum HotelHospitalitySectorType: string
{
    case HOTEL = 'Hotel';

    case LUXURY_HOTEL = 'LuxuryHotel';

    case CONGRESS_HOTEL = 'CongressHotel';

    case HOTEL_GARNI = 'HotelGarni';
}
