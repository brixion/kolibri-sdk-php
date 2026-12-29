<?php

declare(strict_types=1);

/**
 * RentSpecification - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RentSpecification.
 *
 *
 */
enum RentSpecification: string
{
    case SERVICE_CHARGES = 'ServiceCharges';

    case GAS = 'Gas';

    case WATER = 'Water';

    case ELECTRICITY = 'Electricity';

    case FURNISHED = 'Furnished';

    case UPHOLSTERED = 'Upholstered';

    case INTERNET = 'Internet';

    case TELEVISION = 'Television';
}
