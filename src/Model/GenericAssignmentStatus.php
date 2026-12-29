<?php

declare(strict_types=1);

/**
 * GenericAssignmentStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GenericAssignmentStatus.
 *
 *
 */
enum GenericAssignmentStatus: string
{
    case ACTIVE = 'Active';

    case NOT_STARTED = 'NotStarted';

    case POSTPONED = 'Postponed';

    case PENDING = 'Pending';

    case EXECUTED = 'Executed';

    case CANCELLED = 'Cancelled';
}
