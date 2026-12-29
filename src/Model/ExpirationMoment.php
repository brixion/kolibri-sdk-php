<?php

declare(strict_types=1);

/**
 * ExpirationMoment - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ExpirationMoment.
 *
 *
 */
enum ExpirationMoment: string
{
    case EXPIRED = 'Expired';

    case THIS_WEEK = 'ThisWeek';

    case NEXT_WEEK = 'NextWeek';

    case AFTER_NEXT_WEEK = 'AfterNextWeek';

    case NO_END_DATE = 'NoEndDate';
}
