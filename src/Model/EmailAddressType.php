<?php

declare(strict_types=1);

/**
 * EmailAddressType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EmailAddressType.
 *
 *
 */
enum EmailAddressType: string
{
    case OTHER = 'Other';

    case HOME = 'Home';

    case WORK = 'Work';
}
