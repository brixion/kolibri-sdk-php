<?php

declare(strict_types=1);

/**
 * AgendaItemTimeMarker - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaItemTimeMarker.
 *
 *
 */
enum AgendaItemTimeMarker: string
{
    case NONE = 'None';

    case BUSY = 'Busy';

    case FREE = 'Free';

    case OUT_OF_OFFICE = 'OutOfOffice';

    case TENTATIVE = 'Tentative';
}
