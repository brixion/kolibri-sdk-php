<?php

declare(strict_types=1);

/**
 * TaskFollowUp - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TaskFollowUp.
 *
 *
 */
enum TaskFollowUp: string
{
    case NONE = 'None';

    case TODAY = 'Today';

    case TOMORROW = 'Tomorrow';

    case THIS_WEEK = 'ThisWeek';

    case NEXT_WEEK = 'NextWeek';

    case NO_DATE = 'NoDate';
}
