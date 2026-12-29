<?php

declare(strict_types=1);

/**
 * BogCombinationObjectSituation - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BogCombinationObjectSituation.
 *
 *
 */
enum BogCombinationObjectSituation: string
{
    case INDOOR = 'Indoor';

    case BUILT_ON = 'BuiltOn';

    case DETACHED = 'Detached';
}
