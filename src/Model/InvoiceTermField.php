<?php

declare(strict_types=1);

/**
 * InvoiceTermField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InvoiceTermField.
 *
 *
 */
enum InvoiceTermField: string
{
    case PURPOSE = 'Purpose';

    case INVOICE_NUMBER = 'InvoiceNumber';

    case STREET_NAME = 'StreetName';

    case CUSTOMER_NAME = 'CustomerName';
}
