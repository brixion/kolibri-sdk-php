<?php

declare(strict_types=1);

/**
 * TakeOverSpecification - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TakeOverSpecification.
 *
 *
 */
enum TakeOverSpecification: string
{
    case STAYS_BEHIND = 'StaysBehind';

    case GOES_ALONG = 'GoesAlong';

    case DOES_NOT_APPLY = 'DoesNotApply';

    case FOR_ACQUISITION = 'ForAcquisition';
}
