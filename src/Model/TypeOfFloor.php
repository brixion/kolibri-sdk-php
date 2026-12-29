<?php

declare(strict_types=1);

/**
 * TypeOfFloor - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeOfFloor.
 *
 *
 */
enum TypeOfFloor: string
{
    case WOOD = 'Wood';

    case CONCRETE = 'Concrete';

    case OTHER = 'Other';
}
