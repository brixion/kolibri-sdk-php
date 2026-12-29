<?php

declare(strict_types=1);

/**
 * BidStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BidStatus.
 *
 *
 */
enum BidStatus: string
{
    case ACTIVE = 'Active';

    case DENIED = 'Denied';

    case EXPIRED = 'Expired';

    case ACCEPTED = 'Accepted';
}
