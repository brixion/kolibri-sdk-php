<?php

declare(strict_types=1);

/**
 * MessageOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MessageOrderByField.
 *
 * Order message search results by the field indicated by MessageOrderByField.
 */
enum MessageOrderByField: string
{
    case DATE_TIME_CREATED = 'DateTimeCreated';
}
