<?php

declare(strict_types=1);

/**
 * BatchOption - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BatchOption.
 *
 *
 */
enum BatchOption: string
{
    case TEMP_ACCESS_URL = 'TempAccessUrl';

    case CONVERT_TO_PDF = 'ConvertToPdf';

    case USE_DOSSIER_FILE_NAME = 'UseDossierFileName';
}
