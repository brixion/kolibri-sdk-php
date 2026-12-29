<?php

declare(strict_types=1);

/**
 * RentCondition - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RentCondition.
 *
 *
 */
enum RentCondition: string
{
    case PRICE_PER_DAY = 'PricePerDay';

    case PRICE_PER_WEEK = 'PricePerWeek';

    case PRICE_PER_MONTH = 'PricePerMonth';

    case PRICE_PER_QUARTER = 'PricePerQuarter';

    case PRICE_PER_HALF_YEAR = 'PricePerHalfYear';

    case PRICE_PER_YEAR = 'PricePerYear';

    case PRICE_PER_CONTRACT = 'PricePerContract';
}
