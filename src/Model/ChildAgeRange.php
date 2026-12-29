<?php

declare(strict_types=1);

/**
 * ChildAgeRange - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ChildAgeRange.
 *
 *
 */
enum ChildAgeRange: string
{
    case YOUNGER_THEN_SIX = 'YoungerThenSix';

    case SIX_TO_ELEVEN = 'SixToEleven';

    case TWELVE_AND_OLDER = 'TwelveAndOlder';
}
