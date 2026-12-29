<?php

declare(strict_types=1);

/**
 * AssignmentType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AssignmentType.
 *
 *
 */
enum AssignmentType: string
{
    case OBJECT = 'Object';

    case OBJECT_TYPE = 'ObjectType';

    case PROJECT = 'Project';

    case ACQUISITION = 'Acquisition';

    case ACQUISITION_OBJECT = 'AcquisitionObject';

    case GENERIC = 'Generic';
}
