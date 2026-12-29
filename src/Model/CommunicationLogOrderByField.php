<?php

declare(strict_types=1);

/**
 * CommunicationLogOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CommunicationLogOrderByField.
 *
 * Order communicationLog search results by the field indicated by CommunicationLogOrderByField.
 */
enum CommunicationLogOrderByField: string
{
    case DATE = 'Date';
}
