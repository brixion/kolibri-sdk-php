<?php

declare(strict_types=1);

/**
 * VatCondition - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * VatCondition.
 *
 *
 */
enum VatCondition: string
{
    case INCLUDED = 'Included';

    case EXCLUDED = 'Excluded';
}
