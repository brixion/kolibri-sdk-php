<?php

declare(strict_types=1);

/**
 * PavementType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PavementType.
 *
 *
 */
enum PavementType: string
{
    case BITUMEN = 'Bitumen';

    case OTHER = 'Other';

    case PAVERS = 'Pavers';

    case SLABS = 'Slabs';

    case STELCON_CONCRETE_SLABS = 'StelconConcreteSlabs';
}
