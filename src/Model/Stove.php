<?php

declare(strict_types=1);

/**
 * Stove - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Stove.
 *
 *
 */
enum Stove: string
{
    case ELECTRIC = 'Electric';

    case GAS = 'Gas';

    case WOOD = 'Wood';
}
