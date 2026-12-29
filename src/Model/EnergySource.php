<?php

declare(strict_types=1);

/**
 * EnergySource - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EnergySource.
 *
 *
 */
enum EnergySource: string
{
    case GAS = 'Gas';

    case OIL = 'Oil';

    case ELECTRIC = 'Electric';

    case PELLETS = 'Pellets';
}
