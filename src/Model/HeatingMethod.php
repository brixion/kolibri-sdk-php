<?php

declare(strict_types=1);

/**
 * HeatingMethod - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HeatingMethod.
 *
 *
 */
enum HeatingMethod: string
{
    case BOILER = 'Boiler';

    case COAL_STOVE = 'CoalStove';

    case BLOCK_HEATING = 'BlockHeating';

    case DISTRICT_HEATING = 'DistrictHeating';

    case HEARTH = 'Hearth';

    case HOT_AIR_HEATING = 'HotAirHeating';

    case AIR_CONDITIONING = 'AirConditioning';

    case GAS_STOVES = 'GasStoves';

    case FIREPLACE = 'Fireplace';

    case FIREPLACE_OPTION = 'FireplaceOption';

    case HEATED_FLOORS = 'HeatedFloors';

    case PARTIAL_HEATED_FLOORS = 'PartialHeatedFloors';

    case SOLAR_PANELS = 'SolarPanels';

    case NO_HEATING = 'NoHeating';

    case ELECTRIC_HEATING = 'ElectricHeating';

    case WALL_HEATING = 'WallHeating';

    case HEAT_PUMP = 'HeatPump';

    case HEAT_RECOVERY_INSTALLATION = 'HeatRecoveryInstallation';

    case GEOTHERMAL_ENERGY = 'GeothermalEnergy';

    case WOOD_STOVE = 'WoodStove';

    case GAS_STOVE = 'GasStove';

    case FREE_STANDING_HEATING = 'FreeStandingHeating';

    case AUTOMATIC_HEATING = 'AutomaticHeating';

    case STOVE = 'Stove';

    case COMBINED_HEATING = 'CombinedHeating';

    case SOLID_FUEL = 'SolidFuel';

    case ION = 'Ion';

    case WATER_HEATER = 'WaterHeater';

    case ALL_BURNER = 'AllBurner';

    case PELLET_STOVE = 'PelletStove';
}
