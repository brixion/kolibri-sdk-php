<?php

declare(strict_types=1);

/**
 * Priority - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Priority.
 *
 *
 */
enum Priority: string
{
    case LOW = 'Low';

    case MEDIUM = 'Medium';

    case HIGH = 'High';
}
