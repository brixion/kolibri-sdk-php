<?php

declare(strict_types=1);

/**
 * PhraseOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PhraseOrderByField.
 *
 *
 */
enum PhraseOrderByField: string
{
    case DATE_TIME_CREATED = 'DateTimeCreated';

    case TITLE = 'Title';

    case DATE_TIME_MODIFIED = 'DateTimeModified';
}
