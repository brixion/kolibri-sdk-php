<?php

declare(strict_types=1);

/**
 * EventPublicationType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventPublicationType.
 *
 *
 */
enum EventPublicationType: string
{
    case SUCCESS = 'Success';

    case ERROR = 'Error';
}
