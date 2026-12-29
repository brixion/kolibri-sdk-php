<?php

declare(strict_types=1);

/**
 * LeaseholdOwnerType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LeaseholdOwnerType.
 *
 *
 */
enum LeaseholdOwnerType: string
{
    case OTHER = 'Other';

    case MUNICIPALITY = 'Municipality';

    case _PRIVATE = 'Private';
}
