<?php

declare(strict_types=1);

/**
 * ListingType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ListingType.
 *
 *
 */
enum ListingType: string
{
    case HOUSE = 'House';

    case APARTMENT = 'Apartment';

    case PARKING = 'Parking';

    case PLOT = 'Plot';

    case SUMMER_COTTAGE = 'SummerCottage';

    case OTHER = 'Other';

    case PRODUCTION_HALL = 'ProductionHall';

    case OUTDOOR_AREA = 'OutdoorArea';

    case HOTEL_RESTAURANT_CAFE = 'HotelRestaurantCafe';

    case OFFICE = 'Office';

    case LOT = 'Lot';

    case PRACTICE_SPACE = 'PracticeSpace';

    case RETAIL_SPACE = 'RetailSpace';

    case WAREHOUSE = 'Warehouse';

    case WAREHOUSE_PRODUCTION = 'WarehouseProduction';

    case SERVICES = 'Services';

    case GARAGE = 'Garage';

    case ARABLE_COMPANY = 'ArableCompany';

    case LOOSE_SOIL = 'LooseSoil';

    case DAIRY_FARMING_COMPANY = 'DairyFarmingCompany';

    case POULTRY_COMPANY = 'PoultryCompany';

    case HORSES_COMPANY = 'HorsesCompany';

    case PRODUCTION_RIGHTS = 'ProductionRights';

    case HORTICULTURAL = 'Horticultural';

    case PIG_HOLDING = 'PigHolding';

    case VEAL_CALVES_FARMING = 'VealCalvesFarming';

    case AGRICULTURAL_HOUSE = 'AgriculturalHouse';

    case CATTLE_FARMING = 'CattleFarming';

    case BUSINESS_SPACE = 'BusinessSpace';

    case AMMONIAC = 'Ammoniac';

    case AVEBE_SHARES = 'AvebeShares';

    case BEET_QUOTA = 'BeetQuota';

    case MILK_QUOTA = 'MilkQuota';

    case POULTRY_RIGHTS = 'PoultryRights';

    case PAYMENT_ENTITLEMENTS = 'PaymentEntitlements';

    case PIG_RIGHTS = 'PigRights';

    case LEISURE = 'Leisure';

    case INVESTMENT = 'Investment';

    case SOCIAL_PROPERTY = 'SocialProperty';
}
