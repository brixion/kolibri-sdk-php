<?php

declare(strict_types=1);

/**
 * AgendaItemTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaItemTermField.
 *
 * Search for a text in one of the fields indicated by the AgendaItemTermField.
 */
enum AgendaItemTermField: string
{
    case SUBJECT = 'Subject';
}
