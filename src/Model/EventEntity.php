<?php

declare(strict_types=1);

/**
 * EventEntity - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * EventEntity.
 *
 *
 */
enum EventEntity: string
{
    case TASK = 'Task';

    case OBJECT_ASSIGNMENT = 'ObjectAssignment';

    case DOCUMENT_SESSION = 'DocumentSession';

    case COMMUNICATION_LOG = 'CommunicationLog';

    case COMMUNICATION_LOG_BLOB = 'CommunicationLogBlob';
}
