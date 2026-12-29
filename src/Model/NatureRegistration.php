<?php

declare(strict_types=1);

/**
 * NatureRegistration - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * NatureRegistration.
 *
 *
 */
enum NatureRegistration: string
{
    case VOLUNTARILY_FOR_BUSINESS_ECONOMIC_REASONS = 'VoluntarilyForBusinessEconomicReasons';

    case VOLUNTARILY_FOR_PERSONAL_REASONS = 'VoluntarilyForPersonalReasons';

    case FORCED_DUE_TO_BUSINESS_ECONOMIC_REASONS = 'ForcedDueToBusinessEconomicReasons';

    case FORCED_DUE_TO_PERSONAL_REASONS = 'ForcedDueToPersonalReasons';
}
