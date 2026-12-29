<?php

declare(strict_types=1);

/**
 * WithdrawReason - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * WithdrawReason.
 *
 *
 */
enum WithdrawReason: string
{
    case REASON_FOR_MOVING_EXPIRED = 'ReasonForMovingExpired';

    case ASKING_PRICE_NOT_MET = 'AskingPriceNotMet';

    case RENEW_OBJECT_IN_MEDIA = 'RenewObjectInMedia';

    case CHOSE_OTHER_REAL_ESTATE_AGENT = 'ChoseOtherRealEstateAgent';

    case PURCHASED_BY_OWNER = 'PurchasedByOwner';

    case SOLD_BY_OTHER_REAL_ESTATE_AGENT = 'SoldByOtherRealEstateAgent';

    case OWNER_HAS_RENTED_PROPERTY = 'OwnerHasRentedProperty';

    case LOGGED_OF_AS_BOG_OBJECT = 'LoggedOfAsBOGObject';

    case WITHDRAWN_FROM_AUCTION = 'WithdrawnFromAuction';

    case SELLER_CONTINUES_TO_INHABIT = 'SellerContinuesToInhabit';

    case OBJECT_REGISTERED_TWICE = 'ObjectRegisteredTwice';

    case ASSIGNMENT_TERMINATED_BY_REALTOR = 'AssignmentTerminatedByRealtor';
}
