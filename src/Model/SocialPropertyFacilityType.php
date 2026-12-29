<?php

declare(strict_types=1);

/**
 * SocialPropertyFacilityType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SocialPropertyFacilityType.
 *
 *
 */
enum SocialPropertyFacilityType: string
{
    case FIRE_DETECTION_SYSTEM_CONNECTED_TO_COMMUNICATIONS_ROOM = 'FireDetectionSystemConnectedToCommunicationsRoom';

    case PRIVATE_PARKING = 'PrivateParking';

    case ELEVATOR = 'Elevator';

    case SWIMMING_POOL = 'SwimmingPool';

    case OUTDOOR_SPACE = 'OutdoorSpace';

    case DAY_NURSERY = 'DayNursery';

    case OUT_OF_SCHOOL_CARE = 'OutOfSchoolCare';
}
