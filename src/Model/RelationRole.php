<?php

declare(strict_types=1);

/**
 * RelationRole - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RelationRole.
 *
 *
 */
enum RelationRole: string
{
    case VENDOR = 'Vendor';

    case APPLICANT = 'Applicant';

    case NOTARY = 'Notary';

    case PROPERTY_MANAGER = 'PropertyManager';

    case FINANCIAL_ADVISOR = 'FinancialAdvisor';

    case APPRAISER = 'Appraiser';

    case PURCHASING_BROKER = 'PurchasingBroker';

    case INSPECTOR = 'Inspector';

    case STYLIST = 'Stylist';

    case PHOTOGRAPHER = 'Photographer';

    case POTENTIAL = 'Potential';

    case PROJECT_DEVELOPER = 'ProjectDeveloper';

    case OCCUPANT = 'Occupant';

    case SOMEONE_WHO_OPTED = 'SomeoneWhoOpted';

    case CLIENT = 'Client';

    case OFFERING_AGENCY = 'OfferingAgency';

    case TENANT_REPRESENTATION_BROKER = 'TenantRepresentationBroker';

    case RENTAL_AGENT = 'RentalAgent';

    case SALES_BROKER = 'SalesBroker';

    case CONTACT_PERSON = 'ContactPerson';
}
