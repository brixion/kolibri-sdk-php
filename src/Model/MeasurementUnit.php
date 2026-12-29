<?php

declare(strict_types=1);

/**
 * MeasurementUnit - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MeasurementUnit.
 *
 *
 */
enum MeasurementUnit: string
{
    case METRIC = 'Metric';

    case IMPERIAL = 'Imperial';
}
