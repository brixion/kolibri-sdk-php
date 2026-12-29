<?php

declare(strict_types=1);

/**
 * Ownership - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Ownership.
 *
 *
 */
enum Ownership: string
{
    case PROPERTY = 'Property';

    case RENT = 'Rent';

    case LEASE = 'Lease';
}
