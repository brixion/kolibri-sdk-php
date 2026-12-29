<?php

declare(strict_types=1);

/**
 * TaskStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TaskStatus.
 *
 *
 */
enum TaskStatus: string
{
    case NOT_STARTED = 'NotStarted';

    case IN_PROGRESS = 'InProgress';

    case WAITING = 'Waiting';

    case DEFERRED = 'Deferred';

    case COMPLETED = 'Completed';

    case CANCELED = 'Canceled';
}
