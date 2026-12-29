<?php

declare(strict_types=1);

/**
 * AgendaStandardDuration - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaStandardDuration.
 *
 *
 */
enum AgendaStandardDuration: string
{
    case FIFTEEN_MINUTES = 'FifteenMinutes';

    case THIRTY_MINUTES = 'ThirtyMinutes';

    case FORTY_FIVE_MINUTES = 'FortyFiveMinutes';

    case ONE_HOUR = 'OneHour';

    case ONE_AND_A_HALF_HOURS = 'OneAndAHalfHours';

    case TWO_HOURS = 'TwoHours';

    case THREE_HOURS = 'ThreeHours';

    case FOUR_HOURS = 'FourHours';

    case ALL_DAY = 'AllDay';

    case FIVE_MINUTES = 'FiveMinutes';

    case TEN_MINUTES = 'TenMinutes';
}
