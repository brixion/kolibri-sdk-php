<?php

declare(strict_types=1);

/**
 * SocialMediaType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SocialMediaType.
 *
 *
 */
enum SocialMediaType: string
{
    case FACEBOOK = 'Facebook';

    case TWITTER = 'Twitter';

    case TWITTER_WIDGET = 'TwitterWidget';

    case YOU_TUBE = 'YouTube';

    case LINKED_IN = 'LinkedIn';

    case GOOGLE_PLUS = 'GooglePlus';

    case PINTEREST = 'Pinterest';

    case VIDEO = 'Video';
}
