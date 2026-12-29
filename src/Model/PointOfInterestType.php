<?php

declare(strict_types=1);

/**
 * PointOfInterestType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PointOfInterestType.
 *
 *
 */
enum PointOfInterestType: string
{
    case HIGHWAY_EXIT = 'HighwayExit';

    case RAILWAY_STATION = 'RailwayStation';

    case NS_CONTENT = 'NsContent';

    case BUS_HUB = 'BusHub';

    case TRAM_HUB = 'TramHub';

    case METRO_HUB = 'MetroHub';

    case BUS_STOP = 'BusStop';

    case TRAM_STOP = 'TramStop';

    case METRO_STOP = 'MetroStop';

    case BANK_BRANCH = 'BankBranch';

    case ATM = 'ATM';

    case RECREATION = 'Recreation';

    case SUPERMARKET = 'Supermarket';

    case SHOP = 'Shop';

    case RESTAURANT = 'Restaurant';
}
