<?php

declare(strict_types=1);

/**
 * SearchAssignmentPeculiarityType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SearchAssignmentPeculiarityType.
 *
 *
 */
enum SearchAssignmentPeculiarityType: string
{
    case TARGET_GROUP_LISTING = 'TargetGroupListing';

    case RECREATIONAL_LISTING = 'RecreationalListing';

    case MONUMENTAL_LISTING = 'MonumentalListing';

    case TIMESHARE_LISTING = 'TimeshareListing';
}
