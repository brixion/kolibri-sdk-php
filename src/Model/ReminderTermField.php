<?php

declare(strict_types=1);

/**
 * ReminderTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ReminderTermField.
 *
 * Search for a text in one of the fields indicated by the ReminderTermField.
 */
enum ReminderTermField: string
{
    case SUBJECT = 'Subject';

    case LOCATION = 'Location';
}
