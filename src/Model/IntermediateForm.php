<?php

declare(strict_types=1);

/**
 * IntermediateForm - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * IntermediateForm.
 *
 *
 */
enum IntermediateForm: string
{
    case HOME_SALE_GUARANTEE = 'HomeSaleGuarantee';

    case MGE = 'Mge';

    case UNIT_BASED_SALES = 'UnitBasedSales';

    case INTERMEDIATE_FORM_BUY_RENT = 'IntermediateFormBuyRent';

    case DUO = 'Duo';

    case STARTER_LOAN = 'StarterLoan';

    case BUY_SUBSIDY = 'BuySubsidy';

    case BUY_BACK_SCHEME = 'BuyBackScheme';

    case BUY_START = 'BuyStart';
}
