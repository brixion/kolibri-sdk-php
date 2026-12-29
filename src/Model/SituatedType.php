<?php

declare(strict_types=1);

/**
 * SituatedType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SituatedType.
 *
 *
 */
enum SituatedType: string
{
    case INDOOR = 'Indoor';

    case EXTENSION = 'Extension';

    case DETACHED = 'Detached';
}
