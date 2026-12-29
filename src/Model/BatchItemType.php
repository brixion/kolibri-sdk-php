<?php

declare(strict_types=1);

/**
 * BatchItemType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BatchItemType.
 *
 *
 */
enum BatchItemType: string
{
    case DOCUMENT_SESSION = 'DocumentSession';

    case DOSSIER_ITEM = 'DossierItem';

    case INVOICE = 'Invoice';

    case FILE = 'File';
}
