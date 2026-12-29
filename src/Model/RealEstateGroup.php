<?php

declare(strict_types=1);

/**
 * RealEstateGroup - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RealEstateGroup.
 *
 *
 */
enum RealEstateGroup: string
{
    case RESIDENTIAL = 'Residential';

    case COMMERCIAL = 'Commercial';

    case AGRICULTURAL = 'Agricultural';
}
