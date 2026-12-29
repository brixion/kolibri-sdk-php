<?php

declare(strict_types=1);

/**
 * BogCombinationObjectType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BogCombinationObjectType.
 *
 *
 */
enum BogCombinationObjectType: string
{
    case PRACTICE_ROOM = 'PracticeRoom';

    case OFFICE_SPACE = 'OfficeSpace';

    case BUSINESS_SPACE = 'BusinessSpace';

    case RETAIL_SPACE = 'RetailSpace';
}
