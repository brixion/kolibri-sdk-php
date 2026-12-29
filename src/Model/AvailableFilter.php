<?php

declare(strict_types=1);

/**
 * AvailableFilter - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AvailableFilter.
 *
 *
 */
enum AvailableFilter: string
{
    case AVAILABLE = 'Available';

    case IN_USE = 'InUse';
}
