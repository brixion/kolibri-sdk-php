<?php

declare(strict_types=1);

/**
 * AirTreatment - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AirTreatment.
 *
 *
 */
enum AirTreatment: string
{
    case AC = 'AC';

    case MECHANICAL_VENTILATION = 'MechanicalVentilation';

    case TOP_COOLING = 'TopCooling';
}
