<?php

declare(strict_types=1);

/**
 * WaitingTime - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * WaitingTime.
 *
 *
 */
enum WaitingTime: string
{
    case DIRECT = 'Direct';

    case HALF_YEAR = 'HalfYear';

    case IN_CONSULTATION = 'InConsultation';

    case YEAR = 'Year';

    case QUARTER = 'Quarter';
}
