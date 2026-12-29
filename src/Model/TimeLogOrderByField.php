<?php

declare(strict_types=1);

/**
 * TimeLogOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TimeLogOrderByField.
 *
 * Order timeLog search results by the field indicated by TimeLogOrderByField.
 */
enum TimeLogOrderByField: string
{
    case DEFAULT_ORDER = 'DefaultOrder';

    case START_DATE = 'StartDate';

    case END_DATE = 'EndDate';

    case DURATION = 'Duration';
}
