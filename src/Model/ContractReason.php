<?php

declare(strict_types=1);

/**
 * ContractReason - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ContractReason.
 *
 *
 */
enum ContractReason: string
{
    case FOR_SALE = 'ForSale';

    case FOR_RENT = 'ForRent';

    case FOR_SALES_RENTAL = 'ForSalesRental';

    case SOLD = 'Sold';

    case LEASE = 'Lease';

    case THIRD_PARTY_SALE = 'ThirdPartySale';

    case THIRD_PARTY_LEASE = 'ThirdPartyLease';

    case SALES_AUCTION = 'SalesAuction';

    case REGISTRATION = 'Registration';
}
