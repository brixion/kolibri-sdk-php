<?php

declare(strict_types=1);

/**
 * CommunicationLogBlobTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogBlobTermField.
 *
 * Search for a text in one of the fields indicated by the CommunicationLogBlobTermField.
 */
enum CommunicationLogBlobTermField: string
{
    case FILE_NAME = 'FileName';
}
