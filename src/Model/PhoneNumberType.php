<?php

declare(strict_types=1);

/**
 * PhoneNumberType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PhoneNumberType.
 *
 *
 */
enum PhoneNumberType: string
{
    case OTHER = 'Other';

    case HOME = 'Home';

    case WORK = 'Work';

    case MOBILE = 'Mobile';
}
