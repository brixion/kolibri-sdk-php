<?php

declare(strict_types=1);

/**
 * AssignmentOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AssignmentOrderByField.
 *
 * Order relation search results by the field indicated by AssignmentOrderByField.
 */
enum AssignmentOrderByField: string
{
    case LOCALITY_STREET_NAME_AND_NUMBER = 'LocalityStreetNameAndNumber';

    case MODIFICATION_DATE = 'ModificationDate';

    case CREATION_DATE = 'CreationDate';

    case CONSTRUCTION_NUMBER = 'ConstructionNumber';

    case KEY_NUMBER = 'KeyNumber';

    case ACTIVITY_AND_DATE_TIME_MODIFIED = 'ActivityAndDateTimeModified';

    case ASSIGNMENT_TYPE = 'AssignmentType';
}
