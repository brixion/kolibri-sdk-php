<?php

declare(strict_types=1);

/**
 * BuyerType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BuyerType.
 *
 *
 */
enum BuyerType: string
{
    case STARTER = 'Starter';

    case MOVING_ON = 'MovingOn';

    case EXISTING_TENANT = 'ExistingTenant';

    case INVESTOR = 'Investor';

    case EXPAT = 'Expat';

    case PARENT = 'Parent';

    case SECOND_HOUSE = 'SecondHouse';

    case FARMER = 'Farmer';

    case PRIVATE_INDIVIDUAL = 'PrivateIndividual';

    case PROJECT_DEVELOPER = 'ProjectDeveloper';

    case TENANT = 'Tenant';

    case GOVERNMENT = 'Government';

    case OTHER = 'Other';
}
