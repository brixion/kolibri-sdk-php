<?php

declare(strict_types=1);

/**
 * TaskOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TaskOrderByField.
 *
 * Order task search results by the field indicated by TaskOrderByField.
 */
enum TaskOrderByField: string
{
    case DEFAULT_ORDER = 'DefaultOrder';

    case END_DATE = 'EndDate';
}
