<?php

declare(strict_types=1);

/**
 * LeaseholdPeriod - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LeaseholdPeriod.
 *
 *
 */
enum LeaseholdPeriod: string
{
    case MONTH = 'Month';

    case QUARTER = 'Quarter';

    case HALF_YEAR = 'HalfYear';

    case YEAR = 'Year';
}
