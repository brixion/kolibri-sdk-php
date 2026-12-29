<?php

declare(strict_types=1);

/**
 * MatchMailTrigger - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MatchMailTrigger.
 *
 *
 */
enum MatchMailTrigger: string
{
    case ALL_CHANGES = 'AllChanges';

    case PRICE_CHANGES = 'PriceChanges';

    case PICTURE_CHANGES = 'PictureChanges';

    case PICTURE_AND_PRICE_CHANGES = 'PictureAndPriceChanges';
}
