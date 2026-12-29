<?php

declare(strict_types=1);

/**
 * HeatingWaterMethod - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HeatingWaterMethod.
 *
 *
 */
enum HeatingWaterMethod: string
{
    case BOILER = 'Boiler';

    case CENTRAL_HEATING = 'CentralHeating';

    case WATER_HEATER_RENTAL = 'WaterHeaterRental';

    case WATER_HEATER_OWNERSHIP = 'WaterHeaterOwnership';

    case GAS_BOILER_RENTAL = 'GasBoilerRental';

    case GAS_BOILER_OWNERSHIP = 'GasBoilerOwnership';

    case ELECTRIC_BOILER_RENTAL = 'ElectricBoilerRental';

    case ELECTRIC_BOILER_OWNERSHIP = 'ElectricBoilerOwnership';

    case SOLAR_WATER_HEATER = 'SolarWaterHeater';

    case SOLAR_PANELS = 'SolarPanels';

    case DISTRICT_HEATING = 'DistrictHeating';

    case NO_HEATING = 'NoHeating';

    case FLOW_THROUGH_BOILER = 'FlowThroughBoiler';

    case GEOTHERMAL_HEAT = 'GeothermalHeat';
}
