<?php

declare(strict_types=1);

/**
 * RelationGroupType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RelationGroupType.
 *
 *
 */
enum RelationGroupType: string
{
    case USER_DEFINED = 'UserDefined';

    case HOUSE_HUNTERS = 'HouseHunters';

    case WEBSITE_VISITORS = 'WebsiteVisitors';

    case NOTARIES = 'Notaries';

    case TENANTS = 'Tenants';

    case PURCHASERS = 'Purchasers';

    case LESSORS = 'Lessors';

    case VENDORS = 'Vendors';
}
