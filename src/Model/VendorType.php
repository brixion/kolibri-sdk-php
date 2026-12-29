<?php

declare(strict_types=1);

/**
 * VendorType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * VendorType.
 *
 *
 */
enum VendorType: string
{
    case SELLER = 'Seller';

    case VENDOR = 'Vendor';

    case PROVIDER = 'Provider';

    case CLIENT = 'Client';
}
