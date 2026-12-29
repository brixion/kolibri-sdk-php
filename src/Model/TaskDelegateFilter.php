<?php

declare(strict_types=1);

/**
 * TaskDelegateFilter - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TaskDelegateFilter.
 *
 * Search for a text in one of the fields indicated by the TaskTermField.
 */
enum TaskDelegateFilter: string
{
    case ASSIGNED_TO_ME = 'AssignedToMe';

    case DELEGATED = 'Delegated';
}
