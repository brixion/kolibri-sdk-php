<?php

declare(strict_types=1);

/**
 * MediaContractStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MediaContractStatus.
 *
 *
 */
enum MediaContractStatus: string
{
    case INACTIVE = 'Inactive';

    case PENDING_ACTIVATION = 'PendingActivation';

    case ACTIVE = 'Active';

    case DENIED = 'Denied';

    case SUSPENDED = 'Suspended';

    case PENDING_DEACTIVATION = 'PendingDeactivation';
}
