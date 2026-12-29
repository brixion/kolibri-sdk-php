<?php

declare(strict_types=1);

/**
 * ReminderType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ReminderType.
 *
 *
 */
enum ReminderType: string
{
    case AGENDA_ITEM_REMINDER = 'AgendaItemReminder';

    case TASK_REMINDER = 'TaskReminder';
}
