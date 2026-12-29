<?php

declare(strict_types=1);

/**
 * TypeBOG - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeBOG.
 *
 *
 */
enum TypeBOG: string
{
    case SOCIAL_PROPERTY = 'SocialProperty';

    case INVESTMENT = 'Investment';

    case LEISURE = 'Leisure';

    case GARAGEBOX = 'Garagebox';

    case SERVICES = 'Services';

    case WAREHOUSE = 'Warehouse';

    case RETAIL_AREA = 'RetailArea';

    case WAREHOUSE_PRODUCTION = 'WarehouseProduction';

    case LOT = 'Lot';

    case OFFICE = 'Office';

    case HORECA_LISTING = 'HorecaListing';

    case OUTDOOR_AREA = 'OutdoorArea';

    case BUSINESS_HALL = 'BusinessHall';

    case OTHER = 'Other';

    case PRACTIC_AREA = 'PracticArea';
}
