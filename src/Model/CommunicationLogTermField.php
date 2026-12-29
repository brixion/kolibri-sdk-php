<?php

declare(strict_types=1);

/**
 * CommunicationLogTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogTermField.
 *
 * Search for a text in one of the fields indicated by the CommunicationLogTermField.
 */
enum CommunicationLogTermField: string
{
    case SUBJECT = 'Subject';
}
