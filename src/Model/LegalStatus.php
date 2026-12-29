<?php

declare(strict_types=1);

/**
 * LegalStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LegalStatus.
 *
 *
 */
enum LegalStatus: string
{
    case ENTIRE_LOT = 'EntireLot';

    case PARTIAL_LOT = 'PartialLot';

    case APARTMENT_RIGHTS = 'ApartmentRights';

    case COOPERATIVE_OWNERSHIP = 'CooperativeOwnership';

    case EXISTING = 'Existing';

    case NEW_BUILD = 'NewBuild';

    case FREE_SIMPLE = 'FreeSimple';

    case SHARED_OWNERSHIP = 'SharedOwnership';

    case APARTMENT_OWNERSHIP = 'ApartmentOwnership';

    case COOPERATIVE_HOUSING = 'CooperativeHousing';

    case IMMOVABLE_PROPERTY = 'ImmovableProperty';

    case JOINT_ESTATE = 'JointEstate';

    case MOVABLE_PROPERTY = 'MovableProperty';

    case RIGHT_OF_SUPERFICIES = 'RightOfSuperficies';
}
