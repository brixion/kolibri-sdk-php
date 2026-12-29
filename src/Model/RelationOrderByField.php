<?php

declare(strict_types=1);

/**
 * RelationOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RelationOrderByField.
 *
 * Order relation search results by the field indicated by RelationOrderByField.
 */
enum RelationOrderByField: string
{
    case DATE_TIME_CREATED = 'DateTimeCreated';

    case DISPLAY_NAME = 'DisplayName';

    case UPCOMING_BIRTHDAY = 'UpcomingBirthday';
}
