<?php

declare(strict_types=1);

/**
 * CommunicationLogSubType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogSubType.
 *
 *
 */
enum CommunicationLogSubType: string
{
    case CONFIRMATION = 'Confirmation';

    case CANCELLATION = 'Cancellation';

    case REMINDER = 'Reminder';

    case INVITATION = 'Invitation';

    case FOLLOW_UP = 'FollowUp';
}
