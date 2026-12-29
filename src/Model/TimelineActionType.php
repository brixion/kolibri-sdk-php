<?php

declare(strict_types=1);

/**
 * TimelineActionType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TimelineActionType.
 *
 *
 */
enum TimelineActionType: string
{
    case UNKNOWN = 'Unknown';

    case AGENDA_ITEM = 'AgendaItem';

    case INVOICE = 'Invoice';

    case TASK = 'Task';

    case EMAIL = 'Email';

    case SEARCH_PROFILE = 'SearchProfile';

    case CONTACT_ME = 'ContactMe';

    case WEBSITE = 'Website';

    case TRANSACTION = 'Transaction';

    case COMMUNICATION_LOG = 'CommunicationLog';

    case RELOCATION = 'Relocation';

    case BID = 'Bid';

    case KEY_NR_CHANGE = 'KeyNrChange';
}
