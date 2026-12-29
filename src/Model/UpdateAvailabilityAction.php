<?php

declare(strict_types=1);

/**
 * UpdateAvailabilityAction - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * UpdateAvailabilityAction.
 *
 *
 */
enum UpdateAvailabilityAction: string
{
    case TO_RENTED = 'ToRented';

    case TO_SOLD = 'ToSold';

    case TO_WITHDRAWN = 'ToWithdrawn';

    case TO_AVAILABLE = 'ToAvailable';

    case TO_UNDER_OFFER = 'ToUnderOffer';

    case TO_UNDER_OPTION = 'ToUnderOption';
}
