<?php

declare(strict_types=1);

/**
 * DocumentTemplateOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * DocumentTemplateOrderByField.
 *
 * Order Document Template search results by the field indicated by DocumentTemplate OrderByField.
 */
enum DocumentTemplateOrderByField: string
{
    case NAME = 'Name';

    case RECENTLY_USED = 'RecentlyUsed';
}
