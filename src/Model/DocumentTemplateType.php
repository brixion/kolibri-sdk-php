<?php

declare(strict_types=1);

/**
 * DocumentTemplateType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * DocumentTemplateType.
 *
 *
 */
enum DocumentTemplateType: string
{
    case BUY_AGREEMENT = 'BuyAgreement';

    case FORM = 'Form';

    case RENT_AGREEMENT = 'RentAgreement';

    case MEDIATION_ASSIGNMENT = 'MediationAssignment';

    case LEASE_AGREEMENT = 'LeaseAgreement';

    case TAXATION = 'Taxation';

    case OTHER = 'Other';
}
