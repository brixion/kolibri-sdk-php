<?php

declare(strict_types=1);

/**
 * TimelineActionSubType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TimelineActionSubType.
 *
 *
 */
enum TimelineActionSubType: string
{
    case MANDATE = 'Mandate';

    case DATE_WITHDRAWN = 'DateWithdrawn';

    case DATE_AUCTION = 'DateAuction';

    case ENDDATE_RESERVATION = 'EnddateReservation';

    case DATE_AGREEMENTDATE = 'DateAgreementdate';

    case DATE_SOLD = 'DateSold';

    case DATE_TRANSFER = 'DateTransfer';

    case ENDDATE_BANK_WARRANTY = 'EnddateBankWarranty';

    case DATE_RENTED = 'DateRented';

    case PRICE_CHANGE = 'PriceChange';

    case EMAIL = 'Email';

    case PHONE_CALL = 'PhoneCall';
}
