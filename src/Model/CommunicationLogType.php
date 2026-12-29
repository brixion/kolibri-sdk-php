<?php

declare(strict_types=1);

/**
 * CommunicationLogType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogType.
 *
 *
 */
enum CommunicationLogType: string
{
    case UNKNOWN = 'Unknown';

    case EMAIL = 'Email';

    case PHONE_CALL = 'PhoneCall';

    case SMS = 'Sms';
}
