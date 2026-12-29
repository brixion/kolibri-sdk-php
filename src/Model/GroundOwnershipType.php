<?php

declare(strict_types=1);

/**
 * GroundOwnershipType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GroundOwnershipType.
 *
 *
 */
enum GroundOwnershipType: string
{
    case OWN_LAND = 'OwnLand';

    case LEASEHOLD_WITHOUT_PROPERTY_ALLOWANCE = 'LeaseholdWithoutPropertyAllowance';

    case LEASEHOLD_WITH_PROPERTY_ALLOWANCE = 'LeaseholdWithPropertyAllowance';
}
