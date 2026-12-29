<?php

declare(strict_types=1);

/**
 * BalconyType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * BalconyType.
 *
 *
 */
enum BalconyType: string
{
    case CLOSED_BALCONY = 'ClosedBalcony';

    case GLAZED_BALCONY = 'GlazedBalcony';

    case FRENCH_BALCONY = 'FrenchBalcony';

    case BALCONY = 'Balcony';

    case TERRACE = 'Terrace';
}
