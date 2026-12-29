<?php

declare(strict_types=1);

/**
 * ApartmentCharacteristic - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ApartmentCharacteristic.
 *
 *
 */
enum ApartmentCharacteristic: string
{
    case SERVICE_FLAT = 'ServiceFlat';

    case COMMON_APARTMENT = 'CommonApartment';

    case CORRIDOR_FLAT = 'CorridorFlat';

    case BELETAGE = 'Beletage';

    case BASEMENT = 'Basement';

    case DOUBLE_UPPER_HOUSE = 'DoubleUpperHouse';

    case NURSERY_FLAT = 'NurseryFlat';

    case PENTHOUSE = 'Penthouse';

    case DUPLEX = 'Duplex';

    case TRIPLEX = 'Triplex';

    case OTHER = 'Other';

    case KAVLASHVILI = 'Kavlashvili';

    case LVOVI = 'Lvovi';

    case KHRUSHOVI = 'Khrushovi';

    case TUKHARELI = 'Tukhareli';

    case CHEKHURI = 'Chekhuri';

    case KALAKURI = 'Kalakuri';

    case MOSCOW = 'Moscow';

    case NONSTANDARD = 'Nonstandard';
}
