<?php

declare(strict_types=1);

/**
 * ReminderOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ReminderOrderByField.
 *
 * Order reminder search results by the field indicated by ReminderOrderByField.
 */
enum ReminderOrderByField: string
{
    case START_DATE_TIME = 'StartDateTime';

    case REMINDER_TIME = 'ReminderTime';
}
