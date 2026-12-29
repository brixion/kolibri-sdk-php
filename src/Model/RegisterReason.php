<?php

declare(strict_types=1);

/**
 * RegisterReason - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RegisterReason.
 *
 *
 */
enum RegisterReason: string
{
    case RELOCATION_WITHIN_SAME_COUNTRY = 'RelocationWithinSameCountry';

    case RELOCATION_TO_OTHER_COUNTRY = 'RelocationToOtherCountry';

    case BUSINESS_TERMINATION = 'BusinessTermination';

    case DIVEST_BUSINESS_UNIT_OR_LAND = 'DivestBusinessUnitOrLand';
}
