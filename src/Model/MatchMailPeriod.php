<?php

declare(strict_types=1);

/**
 * MatchMailPeriod - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MatchMailPeriod.
 *
 *
 */
enum MatchMailPeriod: string
{
    case NEVER = 'Never';

    case DAILY = 'Daily';

    case WEEKLY = 'Weekly';
}
