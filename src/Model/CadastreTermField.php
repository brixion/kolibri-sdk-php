<?php

declare(strict_types=1);

/**
 * CadastreTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CadastreTermField.
 *
 * Search for a text in one of the fields indicated by the CadastreTermField.
 */
enum CadastreTermField: string
{
    case DISPLAY_NAME = 'DisplayName';
}
