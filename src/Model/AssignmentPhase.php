<?php

declare(strict_types=1);

/**
 * AssignmentPhase - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AssignmentPhase.
 *
 *
 */
enum AssignmentPhase: string
{
    case CONCEPT = 'Concept';

    case INITIATED = 'Initiated';

    case COMPLETED = 'Completed';
}
