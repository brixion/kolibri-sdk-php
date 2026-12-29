<?php

declare(strict_types=1);

/**
 * AcquisitionStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AcquisitionStatus.
 *
 *
 */
enum AcquisitionStatus: string
{
    case _NEW = 'New';

    case UNDER_NEGOCIATION = 'UnderNegociation';

    case DISSOLVED = 'Dissolved';

    case PURCHASED = 'Purchased';

    case RENTED = 'Rented';

    case CANCELED = 'Canceled';
}
