<?php

declare(strict_types=1);

/**
 * CivilState - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CivilState.
 *
 *
 */
enum CivilState: string
{
    case UNKNOWN = 'Unknown';

    case SINGLE = 'Single';

    case UNMARRIED = 'Unmarried';

    case MARRIED_WITH_CONDITIONS = 'MarriedWithConditions';

    case MARRIED_IN_COMMUNITY_OF_PROPERTY = 'MarriedInCommunityOfProperty';

    case LIVING_TOGETHER_IN_CIVIL_PARTNERSHIP = 'LivingTogetherInCivilPartnership';

    case LIVING_TOGETHER_WITHOUT_CIVIL_PARTNERSHIP = 'LivingTogetherWithoutCivilPartnership';

    case PARTNER_REGISTRATION_IN_COMMUNITY_OF_PROPERTY = 'PartnerRegistrationInCommunityOfProperty';

    case PARTNER_REGISTRATION_WITH_TERM_LIFE_INSURANCE = 'PartnerRegistrationWithTermLifeInsurance';

    case PARTNER_REGISTRATION_PARTNERSHIP_WITH_CONDITIONS = 'PartnerRegistrationPartnershipWithConditions';

    case WIDOWER = 'Widower';

    case WIDOW = 'Widow';

    case DIVORCED = 'Divorced';

    case MARRIED = 'Married';

    case MARRIED_IN_LIMITED_COMMUNITY_OF_PROPERTY = 'MarriedInLimitedCommunityOfProperty';
}
