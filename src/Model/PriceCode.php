<?php

declare(strict_types=1);

/**
 * PriceCode - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * PriceCode.
 *
 *
 */
enum PriceCode: string
{
    case HIGHER_BUDGET = 'HigherBudget';

    case PUBLIC_AUCTION = 'PublicAuction';

    case IN_CONSULTATION = 'InConsultation';

    case TO_BE_NEGOTIATED = 'ToBeNegotiated';

    case ON_REQUEST = 'OnRequest';

    case ANY_PLAUSIBLE_BID = 'AnyPlausibleBid';

    case FIXED_PRICE = 'FixedPrice';

    case BY_TENDER = 'ByTender';

    case ASKING_PRICE = 'AskingPrice';
}
