<?php

declare(strict_types=1);

/**
 * HorecaSectorType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HorecaSectorType.
 *
 *
 */
enum HorecaSectorType: string
{
    case BEVERAGES = 'Beverages';

    case FASTFOOD = 'Fastfood';

    case RESTAURANT = 'Restaurant';

    case HOTEL = 'Hotel';
}
