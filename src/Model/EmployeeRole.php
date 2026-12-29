<?php

declare(strict_types=1);

/**
 * EmployeeRole - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EmployeeRole.
 *
 *
 */
enum EmployeeRole: string
{
    case STANDARD = 'Standard';

    case BACK_OFFICE = 'BackOffice';
}
