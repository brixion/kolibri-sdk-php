<?php

declare(strict_types=1);

/**
 * ContactType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ContactType.
 *
 *
 */
enum ContactType: string
{
    case NONE = 'None';

    case SEEKER = 'Seeker';

    case MEMBER = 'Member';
}
