<?php

declare(strict_types=1);

/**
 * EventEntityType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventEntityType.
 *
 *
 */
enum EventEntityType: string
{
    case ADDED = 'Added';

    case UPDATED = 'Updated';

    case DELETED = 'Deleted';

    case UNDELETED = 'Undeleted';
}
