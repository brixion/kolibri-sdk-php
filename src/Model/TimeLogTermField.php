<?php

declare(strict_types=1);

/**
 * TimeLogTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TimeLogTermField.
 *
 * Search for a text in one of the fields indicated by the TimeLogTermField.
 */
enum TimeLogTermField: string
{
    case DESCRIPTION = 'Description';
}
