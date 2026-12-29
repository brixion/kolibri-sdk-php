<?php

declare(strict_types=1);

/**
 * BrochureType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BrochureType.
 *
 *
 */
enum BrochureType: string
{
    case BROCHURE = 'Brochure';

    case CONVERSHEET = 'Conversheet';

    case WINDOW_PRESENTATION = 'WindowPresentation';

    case OTHER = 'Other';
}
