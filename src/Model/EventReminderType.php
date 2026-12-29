<?php

declare(strict_types=1);

/**
 * EventReminderType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventReminderType.
 *
 *
 */
enum EventReminderType: string
{
    case AGENDA = 'Agenda';

    case TASK = 'Task';
}
