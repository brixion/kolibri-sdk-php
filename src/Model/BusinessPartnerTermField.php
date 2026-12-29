<?php

declare(strict_types=1);

/**
 * BusinessPartnerTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BusinessPartnerTermField.
 *
 * Search for a text in one of the fields indicated by the BusinessPartnerTerm.
 */
enum BusinessPartnerTermField: string
{
    case DISPLAY_NAME = 'DisplayName';

    case STREET_NAME_AND_NUMBER = 'StreetNameAndNumber';

    case POSTAL_CODE = 'PostalCode';

    case LOCALITY = 'Locality';
}
