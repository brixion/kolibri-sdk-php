<?php

declare(strict_types=1);

/**
 * MergeFieldType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MergeFieldType.
 *
 *
 */
enum MergeFieldType: string
{
    case TEXT = 'Text';

    case IMAGE_URL = 'ImageUrl';

    case PHONE_NUMBER = 'PhoneNumber';

    case URL = 'Url';

    case EMAIL_ADDRESS = 'EmailAddress';
}
