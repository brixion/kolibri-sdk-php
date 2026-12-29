<?php

declare(strict_types=1);

/**
 * LocationPlace - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * LocationPlace.
 *
 *
 */
enum LocationPlace: string
{
    case FOREST_EDGE = 'ForestEdge';

    case WATERSIDE = 'Waterside';

    case PARK = 'Park';

    case ON_BUSY_STREET = 'OnBusyStreet';

    case ON_QUIET_STREET = 'OnQuietStreet';

    case CENTRAL_CITY_CENTER = 'CentralCityCenter';

    case RESIDENTIAL_AREA = 'ResidentialArea';

    case UNOBSTRUCTED_VIEW = 'UnobstructedView';

    case SHELTERED_LOCATION = 'ShelteredLocation';

    case OPEN_AREA = 'OpenArea';

    case OUTSIDE_VILLAGE = 'OutsideVillage';

    case ON_WATERWAY = 'OnWaterway';

    case FORESTED_AREA = 'ForestedArea';

    case NEAR_RAILWAY_STATION = 'NearRailwayStation';

    case SUBURB = 'Suburb';

    case BUSINESS_PARK = 'BusinessPark';

    case OTHER = 'Other';

    case LRTE = 'LRTE';

    case HARBOR_AREA = 'HarborArea';

    case INDUSTRIAL_AREA = 'IndustrialArea';

    case OFFICE_PARK = 'OfficePark';

    case PRTE = 'PRTE';

    case SHOPPING_CENTER = 'ShoppingCenter';

    case COUNTRYSIDE = 'Countryside';

    case NEAR_HIGHWAY = 'NearHighway';

    case NEAR_PUBLIC_TRANSPORT = 'NearPublicTransport';

    case NEAR_SCHOOL = 'NearSchool';

    case SEASIDE = 'Seaside';

    case SECLUDED_LOCATION = 'SecludedLocation';

    case STANDALONE = 'Standalone';

    case SUB_DIVISION = 'SubDivision';

    case FURNITURE_BOULEVARD = 'FurnitureBoulevard';

    case INDOOR_SHOPPING = 'IndoorShopping';

    case SEA_VIEW = 'SeaView';
}
