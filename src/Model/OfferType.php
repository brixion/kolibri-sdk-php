<?php

declare(strict_types=1);

/**
 * OfferType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * OfferType.
 *
 *
 */
enum OfferType: string
{
    case RENT = 'Rent';

    case SALE = 'Sale';

    case MIXING_FORM = 'MixingForm';
}
