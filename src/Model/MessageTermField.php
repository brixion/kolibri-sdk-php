<?php

declare(strict_types=1);

/**
 * MessageTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MessageTermField.
 *
 * Search for a text in one of the fields indicated by the MessageTermField.
 */
enum MessageTermField: string
{
    case SUBJECT = 'Subject';
}
