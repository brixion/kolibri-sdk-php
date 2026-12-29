<?php

declare(strict_types=1);

/**
 * EventPresenceType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventPresenceType.
 *
 *
 */
enum EventPresenceType: string
{
    case ENTER = 'Enter';

    case UPDATE = 'Update';

    case LEAVE = 'Leave';
}
