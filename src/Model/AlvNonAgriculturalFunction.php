<?php

declare(strict_types=1);

/**
 * AlvNonAgriculturalFunction - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AlvNonAgriculturalFunction.
 *
 *
 */
enum AlvNonAgriculturalFunction: string
{
    case INHABIT = 'Inhabit';

    case CARE_FUNCTION = 'CareFunction';

    case CATERING_OR_RECREATION = 'CateringOrRecreation';

    case NON_AGRICULTURAL_COMPANY = 'NonAgriculturalCompany';

    case STORAGE_OR_CARAVAN_STORAGE = 'StorageOrCaravanStorage';

    case OTHER = 'Other';
}
