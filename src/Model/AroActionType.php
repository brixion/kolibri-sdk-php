<?php

declare(strict_types=1);

/**
 * AroActionType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AroActionType.
 *
 *
 */
enum AroActionType: string
{
    case UNKNOWN = 'UNKNOWN';

    case APPOINTMENT = 'APPOINTMENT';

    case TASK = 'TASK';

    case ELSLABEL = 'ELSLABEL';

    case EMAIL = 'EMAIL';

    case SMS = 'SMS';

    case MATCHMAIL = 'MATCHMAIL';

    case SEARCHPROFILE = 'SEARCHPROFILE';

    case TAXATION = 'TAXATION';

    case CONTACTME = 'CONTACTME';

    case WEBSITE = 'WEBSITE';

    case INVOICE = 'INVOICE';

    case RELOCATION = 'RELOCATION';

    case KEYNRCHANGE = 'KEYNRCHANGE';
}
