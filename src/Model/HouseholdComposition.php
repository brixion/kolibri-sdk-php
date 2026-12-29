<?php

declare(strict_types=1);

/**
 * HouseholdComposition - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HouseholdComposition.
 *
 *
 */
enum HouseholdComposition: string
{
    case PARTNERS_WITHOUT_KIDS_LIVING_AT_HOME = 'PartnersWithoutKidsLivingAtHome';

    case PARTNERS_WITH_KIDS_LIVING_AT_HOME = 'PartnersWithKidsLivingAtHome';

    case PARTNERS_WITH_KIDS_LIVING_AT_HOME_AND_OTHERS = 'PartnersWithKidsLivingAtHomeAndOthers';

    case PARTNERS_AND_OTHERS = 'PartnersAndOthers';

    case SINGLE_PARENT_WITH_KIDS = 'SingleParentWithKids';

    case SINGLE_PARENT_WITH_KIDS_AND_OTHERS = 'SingleParentWithKidsAndOthers';

    case OTHER_COMPOSITION = 'OtherComposition';

    case UNKNOWN = 'Unknown';

    case REFUSED = 'Refused';
}
