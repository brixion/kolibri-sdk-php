<?php

declare(strict_types=1);

/**
 * FolderTreeFileType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * FolderTreeFileType.
 *
 *
 */
enum FolderTreeFileType: string
{
    case UNKNOWN = 'Unknown';

    case DOCUMENT_SESSION = 'DocumentSession';

    case INVOICE = 'Invoice';

    case DOSSIER_ITEM = 'DossierItem';
}
