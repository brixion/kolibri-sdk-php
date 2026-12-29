<?php

declare(strict_types=1);

/**
 * CommissionPaidBy - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommissionPaidBy.
 *
 *
 */
enum CommissionPaidBy: string
{
    case OWNER = 'Owner';

    case CUSTOMER = 'Customer';

    case OWNER_AND_CUSTOMER = 'OwnerAndCustomer';
}
