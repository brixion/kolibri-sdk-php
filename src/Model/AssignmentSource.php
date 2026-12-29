<?php

declare(strict_types=1);

/**
 * AssignmentSource - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AssignmentSource.
 *
 *
 */
enum AssignmentSource: string
{
    case FRIEND = 'Friend';

    case HOUSENET3 = 'Housenet3';

    case INTERNET = 'Internet';

    case WALK_IN = 'WalkIn';

    case COLLEAGUE = 'Colleague';

    case OTHER = 'Other';
}
