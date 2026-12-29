<?php

declare(strict_types=1);

/**
 * Gender - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Gender.
 *
 *
 */
enum Gender: string
{
    case UNKNOWN = 'Unknown';

    case MALE = 'Male';

    case FEMALE = 'Female';

    case OTHER = 'Other';
}
