<?php

declare(strict_types=1);

/**
 * AgendaItemCategoryType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaItemCategoryType.
 *
 *
 */
enum AgendaItemCategoryType: string
{
    case OTHER = 'Other';

    case SURVEY = 'Survey';

    case VIEWING = 'Viewing';

    case SIGNING_DEED = 'SigningDeed';

    case INSPECTION = 'Inspection';
}
