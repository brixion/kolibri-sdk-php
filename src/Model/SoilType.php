<?php

declare(strict_types=1);

/**
 * SoilType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SoilType.
 *
 *
 */
enum SoilType: string
{
    case CLAY = 'Clay';

    case LOAM = 'Loam';

    case PEAT = 'Peat';

    case SAND = 'Sand';

    case SABULOUS_CLAY = 'SabulousClay';
}
