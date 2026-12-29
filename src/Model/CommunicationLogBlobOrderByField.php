<?php

declare(strict_types=1);

/**
 * CommunicationLogBlobOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogBlobOrderByField.
 *
 * Order communicationLogBlob search results by the field indicated by CommunicationLogBlobOrderByField.
 */
enum CommunicationLogBlobOrderByField: string
{
    case FILE_NAME = 'FileName';
}
