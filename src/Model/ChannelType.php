<?php

declare(strict_types=1);

/**
 * ChannelType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ChannelType.
 *
 *
 */
enum ChannelType: string
{
    case PERSONAL_REMINDERS = 'PersonalReminders';

    case PERSONAL_MESSAGING = 'PersonalMessaging';

    case COMPANY_MESSAGING = 'CompanyMessaging';

    case COMPANY_PUBLICATIONS = 'CompanyPublications';

    case COMPANY_PRESENCE = 'CompanyPresence';

    case COMPANY_ENTITY = 'CompanyEntity';

    case API_UPDATES = 'ApiUpdates';
}
