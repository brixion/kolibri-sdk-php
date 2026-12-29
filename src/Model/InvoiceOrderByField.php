<?php

declare(strict_types=1);

/**
 * InvoiceOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InvoiceOrderByField.
 *
 * Order task search results by the field indicated by TaskOrderByField.
 */
enum InvoiceOrderByField: string
{
    case CREATION_DATE = 'CreationDate';

    case INVOICE_DATE = 'InvoiceDate';

    case INVOICE_AMOUNT = 'InvoiceAmount';

    case INVOICE_NUMBER = 'InvoiceNumber';

    case INVOICE_DUE_DATE = 'InvoiceDueDate';

    case INVOICE_STATUS = 'InvoiceStatus';

    case OVER_DUE_INVOICES = 'OverDueInvoices';
}
