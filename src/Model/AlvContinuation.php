<?php

declare(strict_types=1);

/**
 * AlvContinuation - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AlvContinuation.
 *
 *
 */
enum AlvContinuation: string
{
    case CURRENT_FUNCTION = 'CurrentFunction';

    case OTHER_AGRICULTURAL_FUNCTION = 'OtherAgriculturalFunction';

    case NON_AGRICULTURAL_FUNCTION = 'NonAgriculturalFunction';
}
