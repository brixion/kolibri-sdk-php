<?php

declare(strict_types=1);

/**
 * Condition - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Condition.
 *
 *
 */
enum Condition: string
{
    case POOR = 'Poor';

    case POOR_TO_MODERATE = 'PoorToModerate';

    case MODERATE = 'Moderate';

    case MODERATE_TO_HABITABLE = 'ModerateToHabitable';

    case HABITABLE = 'Habitable';

    case HABITABLE_TO_GOOD = 'HabitableToGood';

    case GOOD = 'Good';

    case GOOD_TO_EXCELLENT = 'GoodToExcellent';

    case EXCELLENT = 'Excellent';
}
