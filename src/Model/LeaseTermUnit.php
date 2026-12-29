<?php

declare(strict_types=1);

/**
 * LeaseTermUnit - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LeaseTermUnit.
 *
 *
 */
enum LeaseTermUnit: string
{
    case DAY = 'Day';

    case WEEK = 'Week';

    case MONTH = 'Month';

    case QUARTER = 'Quarter';

    case YEAR = 'Year';
}
