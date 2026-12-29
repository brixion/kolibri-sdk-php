<?php

declare(strict_types=1);

/**
 * GlobalSearchType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GlobalSearchType.
 *
 *
 */
enum GlobalSearchType: string
{
    case RELATIONS = 'Relations';

    case ASSIGNMENTS = 'Assignments';

    case INVOICES = 'Invoices';

    case TASKS = 'Tasks';
}
