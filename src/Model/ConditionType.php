<?php

declare(strict_types=1);

/**
 * ConditionType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ConditionType.
 *
 *
 */
enum ConditionType: string
{
    case ESSENTIAL_REPAIRS_DONE = 'EssentialRepairsDone';

    case FOUNDATION = 'Foundation';

    case FRAMEWORK = 'Framework';

    case NEEDS_RENOVATION = 'NeedsRenovation';

    case NEEDS_DECORATION = 'NeedsDecoration';

    case NEW_BUILDING = 'NewBuilding';

    case NEWLY_DECORATED = 'NewlyDecorated';

    case READY = 'Ready';

    case RENOVATED = 'Renovated';

    case UNDER_CONSTRUCTION = 'UnderConstruction';
}
