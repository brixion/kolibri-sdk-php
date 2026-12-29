<?php

declare(strict_types=1);

/**
 * GardenQuality - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GardenQuality.
 *
 *
 */
enum GardenQuality: string
{
    case TO_CONSTRUCT = 'ToConstruct';

    case DERELICT = 'Derelict';

    case NORMAL = 'Normal';

    case BEAUTIFULLY_LANDSCAPED = 'BeautifullyLandscaped';

    case GROOMED = 'Groomed';

    case CONSTRUCTED_BY_ARCHITECT = 'ConstructedByArchitect';
}
