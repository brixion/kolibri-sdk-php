<?php

declare(strict_types=1);

/**
 * EventPresenceUpdateType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventPresenceUpdateType.
 *
 *
 */
enum EventPresenceUpdateType: string
{
    case ENTER_VIEW = 'EnterView';

    case LEAVE_VIEW = 'LeaveView';

    case ENTER_EDIT = 'EnterEdit';

    case LEAVE_EDIT = 'LeaveEdit';
}
