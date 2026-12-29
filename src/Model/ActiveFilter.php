<?php

declare(strict_types=1);

/**
 * ActiveFilter - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ActiveFilter.
 *
 *
 */
enum ActiveFilter: string
{
    case ACTIVE_OR_INACTIVE = 'ActiveOrInactive';

    case ACTIVE_ONLY = 'ActiveOnly';

    case INACTIVE_ONLY = 'InactiveOnly';
}
