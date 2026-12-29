<?php

declare(strict_types=1);

/**
 * ContractSource - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ContractSource.
 *
 *
 */
enum ContractSource: string
{
    case COLLEAGUE = 'Colleague';

    case HOUSENET3 = 'Housenet3';

    case WALK_IN = 'WalkIn';

    case INTERNET = 'Internet';

    case FRIEND = 'Friend';

    case OTHER = 'Other';
}
