<?php

declare(strict_types=1);

/**
 * CommissionType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommissionType.
 *
 *
 */
enum CommissionType: string
{
    case FIXED = 'Fixed';

    case PERCENTAGE = 'Percentage';

    case FIXED_AND_PERCENTAGE = 'FixedAndPercentage';
}
