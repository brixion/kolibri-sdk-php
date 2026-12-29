<?php

declare(strict_types=1);

/**
 * FamilyIncome - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * FamilyIncome.
 *
 *
 */
enum FamilyIncome: string
{
    case LESS_THEN_MINIMUM = 'LessThenMinimum';

    case MINIMUM_TO_MODAL = 'MinimumToModal';

    case MODAL_TO_TWICE_MODAL = 'ModalToTwiceModal';

    case TWICE_MODAL_TO_THRICE_MODAL = 'TwiceModalToThriceModal';

    case MORE_THEN_THRICE_MODAL = 'MoreThenThriceModal';
}
