<?php

declare(strict_types=1);

/**
 * DocumentSessionOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * DocumentSessionOrderByField.
 *
 * Order DocumentSession search results by the field indicated by DocumentSessionOrderByField.
 */
enum DocumentSessionOrderByField: string
{
    case NAME = 'Name';

    case CREATION_DATE = 'CreationDate';
}
