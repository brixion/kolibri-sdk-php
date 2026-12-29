<?php

declare(strict_types=1);

/**
 * InvoiceDueTerm - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InvoiceDueTerm.
 *
 *
 */
enum InvoiceDueTerm: string
{
    case AFTER3_DAYS = 'After3Days';

    case AFTER7_DAYS = 'After7Days';

    case AFTER14_DAYS = 'After14Days';

    case AFTER21_DAYS = 'After21Days';

    case AFTER28_DAYS = 'After28Days';

    case AFTER1_MONTH = 'After1Month';

    case AFTER2_MONTHS = 'After2Months';

    case TRANSPORT_DATE = 'TransportDate';
}
