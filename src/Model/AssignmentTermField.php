<?php

declare(strict_types=1);

/**
 * AssignmentTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AssignmentTermField.
 *
 * Search for a text in one of the fields indicated by the AssignmentTermField.
 */
enum AssignmentTermField: string
{
    case PUBLIC_REFERENCE = 'PublicReference';

    case STREET_NAME_AND_NUMBER = 'StreetNameAndNumber';

    case POSTAL_CODE = 'PostalCode';

    case LOCALITY = 'Locality';
}
