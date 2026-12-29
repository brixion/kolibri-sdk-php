<?php

declare(strict_types=1);

/**
 * MovingReason - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MovingReason.
 *
 *
 */
enum MovingReason: string
{
    case LIVING_ON_THEIR_OWN = 'LivingOnTheirOwn';

    case MARRIAGE_OR_LIVE_TOGETHER = 'MarriageOrLiveTogether';

    case DIVORCE = 'Divorce';

    case TOO_LARGE = 'TooLarge';

    case TOO_SMALL = 'TooSmall';

    case WANT_TO_BUY = 'WantToBuy';

    case WANT_TO_RENT = 'WantToRent';

    case ARCHITECTURAL_QUALITY = 'ArchitecturalQuality';

    case NUISANCE_OF_RESIDENTS = 'NuisanceOfResidents';

    case BETTER_ACCESSIBILITY = 'BetterAccessibility';

    case LESS_PARKING_PRESSURE = 'LessParkingPressure';

    case KIND_OF_BUILDINGS = 'KindOfBuildings';

    case RESIDENTS = 'Residents';

    case SERVICES = 'Services';

    case INSECURITY_OR_CRIME = 'InsecurityOrCrime';

    case HEALTHCARE_OR_NEED_FOR_CARE = 'HealthcareOrNeedForCare';

    case STUDY = 'Study';

    case WORK = 'Work';

    case CLOSER_TO_FAMILY_FRIENDS_OR_ACQUAINTANCES = 'CloserToFamilyFriendsOrAcquaintances';

    case OTHER_REASON = 'OtherReason';
}
