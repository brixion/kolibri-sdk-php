<?php

declare(strict_types=1);

/**
 * BidOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BidOrderByField.
 *
 *
 */
enum BidOrderByField: string
{
    case DEFAULT_ORDER = 'DefaultOrder';

    case AMOUNT = 'Amount';

    case BID_DATE_TIME = 'BidDateTime';

    case VALID_UNTIL = 'ValidUntil';
}
