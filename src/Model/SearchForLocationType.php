<?php

declare(strict_types=1);

/**
 * SearchForLocationType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SearchForLocationType.
 *
 *
 */
enum SearchForLocationType: string
{
    case PLACE = 'Place';

    case POSTAL_CODE = 'PostalCode';

    case POSTAL_CODE_RANGE = 'PostalCodeRange';
}
