<?php

declare(strict_types=1);

/**
 * CompanyListingOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CompanyListingOrderByField.
 *
 * Order company listing search results by the field indicated by CompanyListingOrderByField.
 */
enum CompanyListingOrderByField: string
{
    case CREATION_DATE_TIME = 'CreationDateTime';
}
