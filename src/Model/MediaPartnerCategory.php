<?php

declare(strict_types=1);

/**
 * MediaPartnerCategory - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MediaPartnerCategory.
 *
 *
 */
enum MediaPartnerCategory: string
{
    case OTHER = 'Other';

    case PORTAL = 'Portal';

    case PRINTING = 'Printing';

    case PHOTO_AND_VIDEO = 'PhotoAndVideo';

    case PRESENTATION_COLUMN = 'PresentationColumn';

    case MAPS = 'Maps';

    case SOCIAL_MEDIA = 'SocialMedia';
}
