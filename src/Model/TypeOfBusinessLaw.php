<?php

declare(strict_types=1);

/**
 * TypeOfBusinessLaw - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeOfBusinessLaw.
 *
 *
 */
enum TypeOfBusinessLaw: string
{
    case BP_RIGHTS = 'BpRights';

    case HORIZONTAL = 'Horizontal';

    case COOPERATIVE = 'Cooperative';

    case LEASEHOLD_ESTATE = 'LeaseholdEstate';

    case EASEMENTS = 'Easements';

    case PROTECTED_MONUMENT = 'ProtectedMonument';

    case PROTECTED_CITY_VILLAGE_SCAPE = 'ProtectedCityVillageScape';

    case CATERING_CONCENTRATION_AREA = 'CateringConcentrationArea';

    case INDUSTRY_LIMITATION = 'IndustryLimitation';

    case CATEGRING_ALLOWED = 'CategringAllowed';

    case SELF_INTEREST = 'SelfInterest';

    case CLEARED = 'Cleared';
}
