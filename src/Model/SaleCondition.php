<?php

declare(strict_types=1);

/**
 * SaleCondition - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * SaleCondition.
 *
 *
 */
enum SaleCondition: string
{
    case COSTS_BUYER = 'CostsBuyer';

    case FREE_ON_NAME = 'FreeOnName';

    case COSTS_SPLIT = 'CostsSplit';
}
