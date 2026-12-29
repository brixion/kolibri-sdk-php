<?php

declare(strict_types=1);

/**
 * PaidFilter - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PaidFilter.
 *
 *
 */
enum PaidFilter: string
{
    case PAID_OR_NOT_PAID = 'PaidOrNotPaid';

    case NOT_PAID_ONLY = 'NotPaidOnly';

    case PAID_ONLY = 'PaidOnly';
}
