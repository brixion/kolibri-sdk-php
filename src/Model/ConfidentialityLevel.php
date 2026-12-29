<?php

declare(strict_types=1);

/**
 * ConfidentialityLevel - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ConfidentialityLevel.
 *
 *
 */
enum ConfidentialityLevel: string
{
    case LIMITED_AUDIENCE = 'LimitedAudience';

    case _PUBLIC = 'Public';

    case CONFIDENTIAL = 'Confidential';
}
