<?php

declare(strict_types=1);

/**
 * AgendaItemCategoryOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaItemCategoryOrderByField.
 *
 * Order AgendaItemCategories search results by the field indicated by AgendaItemCategoryOrderByField.
 */
enum AgendaItemCategoryOrderByField: string
{
    case DISPLAY_NAME = 'DisplayName';

    case PARENT_TYPE = 'ParentType';
}
