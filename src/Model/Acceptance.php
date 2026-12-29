<?php

declare(strict_types=1);

/**
 * Acceptance - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Acceptance.
 *
 *
 */
enum Acceptance: string
{
    case IN_CONSULTATION = 'InConsultation';

    case PER_DATE = 'PerDate';

    case DIRECTLY = 'Directly';
}
