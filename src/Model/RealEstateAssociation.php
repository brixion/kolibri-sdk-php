<?php

declare(strict_types=1);

/**
 * RealEstateAssociation - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RealEstateAssociation.
 *
 *
 */
enum RealEstateAssociation: string
{
    case INDEPENDENT = 'Independent';

    case VBO = 'Vbo';

    case VASTGOED_PRO = 'VastgoedPro';

    case NVM = 'Nvm';

    case UNKNOWN = 'Unknown';
}
