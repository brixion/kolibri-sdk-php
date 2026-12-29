<?php

declare(strict_types=1);

/**
 * CommunicationLogDirection - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogDirection.
 *
 *
 */
enum CommunicationLogDirection: string
{
    case UNKNOWN = 'Unknown';

    case INCOMING = 'Incoming';

    case OUTGOING = 'Outgoing';
}
