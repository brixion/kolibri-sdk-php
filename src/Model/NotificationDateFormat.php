<?php

declare(strict_types=1);

/**
 * NotificationDateFormat - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * NotificationDateFormat.
 *
 *
 */
enum NotificationDateFormat: string
{
    case DAYS = 'Days';

    case WEEKS = 'Weeks';

    case MONTHS = 'Months';

    case YEARS = 'Years';
}
