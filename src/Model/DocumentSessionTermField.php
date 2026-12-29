<?php

declare(strict_types=1);

/**
 * DocumentSessionTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * DocumentSessionTermField.
 *
 * Search for a text in one of the fields indicated by the TermField.
 */
enum DocumentSessionTermField: string
{
    case NAME = 'Name';
}
