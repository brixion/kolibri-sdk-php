<?php

declare(strict_types=1);

/**
 * AvailabilityStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AvailabilityStatus.
 *
 *
 */
enum AvailabilityStatus: string
{
    case AVAILABLE = 'Available';

    case UNDER_BID = 'UnderBid';

    case UNDER_OPTION = 'UnderOption';

    case SOLD_UNDER_CONDITION = 'SoldUnderCondition';

    case RENTED_UNDER_CONDITION = 'RentedUnderCondition';

    case SOLD = 'Sold';

    case RENTED = 'Rented';

    case WITHDRAWN = 'Withdrawn';

    case FARMED_UNDER_CONDITION = 'FarmedUnderCondition';

    case FARMED = 'Farmed';

    case LEASED_UNDER_CONDITION = 'LeasedUnderCondition';

    case LEASED = 'Leased';
}
