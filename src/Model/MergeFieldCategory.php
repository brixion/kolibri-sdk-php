<?php

declare(strict_types=1);

/**
 * MergeFieldCategory - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MergeFieldCategory.
 *
 *
 */
enum MergeFieldCategory: string
{
    case CONTACT_PERSON = 'ContactPerson';

    case OBJECT_ASSIGNMENT = 'ObjectAssignment';

    case EMPLOYEE = 'Employee';

    case AGENDA_ITEM = 'AgendaItem';

    case OFFICE = 'Office';

    case COMPANY = 'Company';

    case ACQUISITION_OBJECT_ASSIGNMENT = 'AcquisitionObjectAssignment';
}
