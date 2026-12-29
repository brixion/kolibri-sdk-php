<?php

declare(strict_types=1);

/**
 * AgendaItemOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaItemOrderByField.
 *
 * Order AgendaItem search results by the field indicated by AgendaItemOrderByField.
 */
enum AgendaItemOrderByField: string
{
    case START_DATE_TIME = 'StartDateTime';
}
