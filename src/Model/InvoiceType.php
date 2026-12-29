<?php

declare(strict_types=1);

/**
 * InvoiceType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InvoiceType.
 *
 *
 */
enum InvoiceType: string
{
    case BUSINESS_TO_CONSUMER_INVOICE = 'BusinessToConsumerInvoice';

    case BUSINESS_TO_BUSINESS_INVOICE = 'BusinessToBusinessInvoice';
}
