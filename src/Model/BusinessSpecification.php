<?php

declare(strict_types=1);

/**
 * BusinessSpecification - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BusinessSpecification.
 *
 *
 */
enum BusinessSpecification: string
{
    case GOODWILL = 'Goodwill';

    case INVENTORY = 'Inventory';

    case STAFF = 'Staff';
}
