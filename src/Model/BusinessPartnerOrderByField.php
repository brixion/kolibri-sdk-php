<?php

declare(strict_types=1);

/**
 * BusinessPartnerOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BusinessPartnerOrderByField.
 *
 * Order BusinessPartners search results by the field indicated by BusinessPartnerOrderByField.
 */
enum BusinessPartnerOrderByField: string
{
    case DISPLAY_NAME = 'DisplayName';
}
