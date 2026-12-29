<?php

declare(strict_types=1);

/**
 * ResidentialFacility - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ResidentialFacility.
 *
 *
 */
enum ResidentialFacility: string
{
    case MECHANICAL_VENTILATION = 'MechanicalVentilation';

    case ALARM_SYSTEM = 'AlarmSystem';

    case SHUTTERS = 'Shutters';

    case TV_CABLE = 'TvCable';

    case OUTDOOR_BLINDS = 'OutdoorBlinds';

    case POOL = 'Pool';

    case ELEVATOR = 'Elevator';

    case AIR_CONDITIONING = 'AirConditioning';

    case WINDMILL = 'Windmill';

    case SOLAR_COLLECTORS = 'SolarCollectors';

    case SATELLITE_DISH = 'SatelliteDish';

    case JACUZZI = 'Jacuzzi';

    case STEAM_CABIN = 'SteamCabin';

    case SMOKE_CHANNEL = 'SmokeChannel';

    case SLIDING_DOORS = 'SlidingDoors';

    case FRENCH_BALCONY = 'FrenchBalcony';

    case ROOF_WINDOW = 'RoofWindow';

    case SAUNA = 'Sauna';

    case FIBER_OPTIC_CABLE = 'FiberOpticCable';

    case INTERNET = 'Internet';

    case PHONE = 'Phone';

    case CONDITIONING = 'Conditioning';

    case SOLAR_PANELS = 'SolarPanels';

    case CCTV = 'Cctv';

    case HOME_AUTOMATION = 'HomeAutomation';

    case BALANCE_VENTILATION = 'BalanceVentilation';

    case NATURAL_VENTILATION = 'NaturalVentilation';
}
