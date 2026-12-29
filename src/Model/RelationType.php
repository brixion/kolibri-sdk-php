<?php

declare(strict_types=1);

/**
 * RelationType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RelationType.
 *
 *
 */
enum RelationType: string
{
    case EMPLOYEE = 'Employee';

    case CONTACT_PERSON = 'ContactPerson';

    case CONTACT_COMPANY = 'ContactCompany';

    case OFFICE = 'Office';
}
