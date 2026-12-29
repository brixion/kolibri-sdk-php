<?php

declare(strict_types=1);

/**
 * EventCategory - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventCategory.
 *
 *
 */
enum EventCategory: string
{
    case REMINDER = 'Reminder';

    case MESSAGE = 'Message';

    case PUBLICATION = 'Publication';

    case PRESENCE = 'Presence';

    case ENTITY = 'Entity';
}
