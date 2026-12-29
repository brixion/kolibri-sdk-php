<?php

declare(strict_types=1);

/**
 * EventMessageType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventMessageType.
 *
 *
 */
enum EventMessageType: string
{
    case MAIL = 'Mail';

    case SUPPORT = 'Support';

    case VIEWING = 'Viewing';

    case CONTACT = 'Contact';

    case WEBSITE_VISITOR = 'WebsiteVisitor';
}
