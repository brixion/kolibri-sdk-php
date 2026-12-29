<?php

declare(strict_types=1);

/**
 * ApplicantType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ApplicantType.
 *
 *
 */
enum ApplicantType: string
{
    case PURCHASER = 'Purchaser';

    case TENANT = 'Tenant';

    case REQUESTER = 'Requester';
}
