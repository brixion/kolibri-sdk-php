<?php

declare(strict_types=1);

/**
 * PollutionType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PollutionType.
 *
 *
 */
enum PollutionType: string
{
    case REMOVED = 'Removed';

    case CERTIFIED = 'Certified';

    case FILLED = 'Filled';
}
