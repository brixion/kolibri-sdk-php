<?php

declare(strict_types=1);

/**
 * CommunicationLogBlobType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogBlobType.
 *
 *
 */
enum CommunicationLogBlobType: string
{
    case ATTACHMENT = 'Attachment';

    case CONTENT = 'Content';

    case MAIL_MESSAGE = 'MailMessage';

    case SMS_MESSAGE = 'SmsMessage';
}
