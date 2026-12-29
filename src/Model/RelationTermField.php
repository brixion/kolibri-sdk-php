<?php

declare(strict_types=1);

/**
 * RelationTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RelationTermField.
 *
 * Search for a text in one of the fields indicated by the RelationTermField.
 */
enum RelationTermField: string
{
    case DISPLAY_NAME = 'DisplayName';

    case STREET_NAME_AND_NUMBER = 'StreetNameAndNumber';

    case POSTAL_CODE = 'PostalCode';

    case LOCALITY = 'Locality';

    case PHONE_NUMBER = 'PhoneNumber';

    case MOBILE_PHONE_NUMBER = 'MobilePhoneNumber';

    case EMAIL_ADDRESS = 'EmailAddress';
}
