<?php

declare(strict_types=1);

/**
 * PublicationStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PublicationStatus.
 *
 *
 */
enum PublicationStatus: string
{
    case INACTIVE = 'Inactive';

    case PUBLISH_REQUEST_ENQUEUED = 'PublishRequestEnqueued';

    case WAITING_FOR_EXCHANGE_ENTITY_CONTRACT = 'WaitingForExchangeEntityContract';

    case WAITING_FOR_OBLIGATORY_PUBLICATIONS = 'WaitingForObligatoryPublications';

    case PUBLISHED = 'Published';

    case REJECTED = 'Rejected';

    case WITHDRAWN = 'Withdrawn';

    case OFFERED = 'Offered';
}
