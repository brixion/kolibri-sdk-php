<?php

declare(strict_types=1);

/**
 * AgeRange - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgeRange.
 *
 *
 */
enum AgeRange: string
{
    case BELOW_TWENTY_FIVE = 'BelowTwentyFive';

    case TWENTY_FIVE_TO_THIRTY_FOUR = 'TwentyFiveToThirtyFour';

    case THIRTY_FIVE_TO_FORTY_FOUR = 'ThirtyFiveToFortyFour';

    case FORTY_FIVE_TO_FIFTY_FOUR = 'FortyFiveToFiftyFour';

    case FIFTY_FIVE_TO_SIXTY_FOUR = 'FiftyFiveToSixtyFour';

    case SIXTY_FIVE_TO_SEVENTY_FOUR = 'SixtyFiveToSeventyFour';

    case SEVENTY_FIVE_AND_OLDER = 'SeventyFiveAndOlder';
}
