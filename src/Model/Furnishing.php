<?php

declare(strict_types=1);

/**
 * Furnishing - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Furnishing.
 *
 *
 */
enum Furnishing: string
{
    case FURNISHED = 'Furnished';

    case UPHOLSTERED = 'Upholstered';

    case AS_SHELL = 'AsShell';

    case OPTION_FOR_FURNISHED = 'OptionForFurnished';
}
