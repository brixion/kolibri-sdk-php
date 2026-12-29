<?php

declare(strict_types=1);

/**
 * InvoiceStatus - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InvoiceStatus.
 *
 *
 */
enum InvoiceStatus: string
{
    case DRAFT = 'Draft';

    case OPEN = 'Open';

    case OPEN_FIRST_REMINDER = 'OpenFirstReminder';

    case OPEN_SECOND_REMINDER = 'OpenSecondReminder';

    case OPEN_COLLECTION_AGENCY = 'OpenCollectionAgency';

    case PAID = 'Paid';

    case NOTARY = 'Notary';

    case OPEN_PAYMENT_ARRANGEMENT = 'OpenPaymentArrangement';

    case CREDITED = 'Credited';
}
