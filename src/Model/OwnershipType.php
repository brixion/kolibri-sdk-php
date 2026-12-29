<?php

declare(strict_types=1);

/**
 * OwnershipType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * OwnershipType.
 *
 *
 */
enum OwnershipType: string
{
    case FULL_OWNERSHIP = 'FullOwnership';

    case LEASEHOLD = 'Leasehold';

    case LEASEHOLD_PROPERTY_TAX = 'LeaseholdPropertyTax';

    case UNDER_LEASEHOLD = 'UnderLeasehold';

    case LEASEHOLD_ESTATE = 'LeaseholdEstate';

    case PROPERTY_ENCUMBERED_WITH_SUPERSTRUCTURE = 'PropertyEncumberedWithSuperstructure';

    case LEASEHOLD_SUPERSTRUCTURE = 'LeaseholdSuperstructure';

    case PROPERTY_ENCUMBERED_WITH_LEASEHOLD_SUPERSTRUCTURE = 'PropertyEncumberedWithLeaseholdSuperstructure';

    case PERPETUAL_GROUND_RENT = 'PerpetualGroundRent';

    case PROPERTY_ENCUMBERED_WITH_PERPETUAL_GROUND_RENT = 'PropertyEncumberedWithPerpetualGroundRent';

    case CITY_LAW = 'CityLaw';

    case PROPERTY_ENCUMBERED_WITH_CITY_LAW = 'PropertyEncumberedWithCityLaw';

    case UNDER_RIGHT_OF_APPEAL = 'UnderRightOfAppeal';

    case USUFRUCT = 'Usufruct';

    case PROPERTY_ENCUMBERED_WITH_USUFRUCT = 'PropertyEncumberedWithUsufruct';

    case OCCUPANCY = 'Occupancy';

    case PROPERTY_ENCUMBERED_WITH_OCCUPANCY = 'PropertyEncumberedWithOccupancy';

    case PROPERTY_ENCUMBERED_WITH_LIMITED_RIGHTS = 'PropertyEncumberedWithLimitedRights';

    case LEASEHOLD_ENCUMBERED_WITH_USUFRUCT = 'LeaseholdEncumberedWithUsufruct';

    case SUPERSTRUCTURE_ENCUMBERED_WITH_USUFRUCT = 'SuperstructureEncumberedWithUsufruct';

    case LEASEHOLD_SUPERSTRUCTURE_ENCUMBERED_WITH_USUFRUCT = 'LeaseholdSuperstructureEncumberedWithUsufruct';

    case RIGHT_OF_APPEAL_ENCUMBERED_WITH_USUFRUCT = 'RightOfAppealEncumberedWithUsufruct';

    case LEASEHOLD_ENCUMBERED_WITH_OCCUPANCY = 'LeaseholdEncumberedWithOccupancy';

    case SUPERSTRUCTURE_ENCUMBERED_WITH_OCCUPANCY = 'SuperstructureEncumberedWithOccupancy';

    case LEASEHOLD_SUPERSTRUCTURE_ENCUMBERED_WITH_OCCUPANCY = 'LeaseholdSuperstructureEncumberedWithOccupancy';

    case RIGHT_OF_APPEAL_ENCUMBERED_WITH_OCCUPANCY = 'RightOfAppealEncumberedWithOccupancy';

    case SEE_DEED = 'SeeDeed';

    case MANDELIG = 'Mandelig';

    case RIGHT_OF_OVERHANG = 'RightOfOverhang';
}
