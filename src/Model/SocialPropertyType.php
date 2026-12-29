<?php

declare(strict_types=1);

/**
 * SocialPropertyType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SocialPropertyType.
 *
 *
 */
enum SocialPropertyType: string
{
    case HEALTHCARE = 'Healthcare';

    case SPORTS = 'Sports';

    case CULTURAL = 'Cultural';

    case RELIGIOUS = 'Religious';

    case EDUCATIONAL = 'Educational';
}
