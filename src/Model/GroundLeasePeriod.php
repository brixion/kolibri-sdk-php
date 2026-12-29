<?php

declare(strict_types=1);

/**
 * GroundLeasePeriod - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GroundLeasePeriod.
 *
 *
 */
enum GroundLeasePeriod: string
{
    case PERMANENT = 'Permanent';

    case TEMPORARY = 'Temporary';

    case ONGOING = 'Ongoing';
}
