<?php

declare(strict_types=1);

/**
 * SearchAssignmentFacilityType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SearchAssignmentFacilityType.
 *
 *
 */
enum SearchAssignmentFacilityType: string
{
    case BALCONY = 'Balcony';

    case GARDEN = 'Garden';

    case GARAGE = 'Garage';

    case STORAGE = 'Storage';

    case CABLE_TV_CONNECTION = 'CableTvConnection';

    case BASEMENT = 'Basement';

    case ELECTRICITY_CONNECTION = 'ElectricityConnection';

    case ELEVATOR_IN_BUILDING = 'ElevatorInBuilding';

    case FIBERGLASS_CONNECTION = 'FiberglassConnection';

    case GAS_CONNECTION = 'GasConnection';

    case INTERNET_CONNECTION = 'InternetConnection';

    case ELEVATOR = 'Elevator';

    case PARKING_SPACE = 'ParkingSpace';

    case PHONE_CONNECTION = 'PhoneConnection';

    case SEWER_CONNECTION = 'SewerConnection';

    case WATER_CONNECTION = 'WaterConnection';

    case FIREPLACE = 'Fireplace';

    case CENTRAL_HEATING = 'CentralHeating';

    case SAUNA = 'Sauna';

    case BATH = 'Bath';

    case SWIMMING_POOL = 'SwimmingPool';

    case JACUZZI = 'Jacuzzi';

    case STEAM_CABIN = 'SteamCabin';
}
