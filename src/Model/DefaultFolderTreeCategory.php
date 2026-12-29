<?php

declare(strict_types=1);

/**
 * DefaultFolderTreeCategory - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * DefaultFolderTreeCategory.
 *
 *
 */
enum DefaultFolderTreeCategory: string
{
    case UNKNOWN = 'Unknown';

    case REAL_ESTATE_AGENCY = 'RealEstateAgency';

    case OFFICE = 'Office';

    case EMPLOYEE = 'Employee';

    case CONCTACT_PERSONS = 'ConctactPersons';

    case CONTACT_COMPANIES = 'ContactCompanies';

    case OBJECT_ASSIGNMENT_RESIDENTIAL_FOR_SALE = 'ObjectAssignmentResidentialForSale';

    case OBJECT_ASSIGNMENT_RESIDENTIAL_FOR_RENT = 'ObjectAssignmentResidentialForRent';

    case OBJECT_ASSIGNMENT_COMMERCIAL_FOR_SALE = 'ObjectAssignmentCommercialForSale';

    case OBJECT_ASSIGNMENT_COMMERCIAL_FOR_RENT = 'ObjectAssignmentCommercialForRent';

    case OBJECT_ASSIGNMENT_AGRICULTURAL_FOR_SALE = 'ObjectAssignmentAgriculturalForSale';

    case OBJECT_ASSIGNMENT_AGRICULTURAL_FOR_RENT = 'ObjectAssignmentAgriculturalForRent';

    case OBJECT_TYPE_ASSIGNMENT_RESIDENTIAL = 'ObjectTypeAssignmentResidential';

    case OBJECT_TYPE_ASSIGNMENT_COMMERCIAL = 'ObjectTypeAssignmentCommercial';

    case OBJECT_TYPE_ASSIGNMENT_AGRICULTURAL = 'ObjectTypeAssignmentAgricultural';

    case PROJECT_ASSIGNMENT_RESIDENTIAL = 'ProjectAssignmentResidential';

    case PROJECT_ASSIGNMENT_COMMERCIAL = 'ProjectAssignmentCommercial';

    case PROJECT_ASSIGNMENT_AGRICULTURAL = 'ProjectAssignmentAgricultural';

    case ACQUISITION_ASSIGNMENT_FOR_SALE = 'AcquisitionAssignmentForSale';

    case ACQUISITION_ASSIGNMENT_FOR_RENT = 'AcquisitionAssignmentForRent';

    case ACQUISITION_OBJECT_ASSIGNMENT_FOR_SALE = 'AcquisitionObjectAssignmentForSale';

    case ACQUISITION_OBJECT_ASSIGNMENT_FOR_RENT = 'AcquisitionObjectAssignmentForRent';

    case GENERIC_ASSIGNMENT = 'GenericAssignment';
}
