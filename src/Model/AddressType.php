<?php

declare(strict_types=1);

/**
 * AddressType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AddressType.
 *
 *
 */
enum AddressType: string
{
    case PAST = 'Past';

    case FUTURE = 'Future';

    case CURRENT = 'Current';
}
