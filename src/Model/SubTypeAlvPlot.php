<?php

declare(strict_types=1);

/**
 * SubTypeAlvPlot - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SubTypeAlvPlot.
 *
 *
 */
enum SubTypeAlvPlot: string
{
    case ARABLE = 'Arable';

    case LAKE = 'Lake';

    case MIX_USE = 'MixUse';

    case ORCHARDS = 'Orchards';

    case PASTURE = 'Pasture';

    case VINEYARDS = 'Vineyards';

    case OTHER = 'Other';
}
