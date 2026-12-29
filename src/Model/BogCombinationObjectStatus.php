<?php

declare(strict_types=1);

/**
 * BogCombinationObjectStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BogCombinationObjectStatus.
 *
 *
 */
enum BogCombinationObjectStatus: string
{
    case PRESENT = 'Present';

    case POSSIBLE = 'Possible';
}
