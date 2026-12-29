<?php

declare(strict_types=1);

/**
 * TypeOfHabitation - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeOfHabitation.
 *
 *
 */
enum TypeOfHabitation: string
{
    case BUY = 'Buy';

    case RENT = 'Rent';

    case RESIDENT = 'Resident';

    case OTHER = 'Other';
}
