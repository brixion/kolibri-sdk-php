<?php

declare(strict_types=1);

/**
 * FormElementType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * FormElementType.
 *
 *
 */
enum FormElementType: string
{
    case TEXT = 'Text';

    case INTEGER = 'Integer';

    case DECIMAL = 'Decimal';

    case DATE = 'Date';

    case DROP_DOWN = 'DropDown';

    case HEADING = 'Heading';
}
