<?php

declare(strict_types=1);

/**
 * StorageRoomType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * StorageRoomType.
 *
 *
 */
enum StorageRoomType: string
{
    case ATTACHED_STONE = 'AttachedStone';

    case ATTACHED_WOOD = 'AttachedWood';

    case DETACHED_STONE = 'DetachedStone';

    case DETACHED_WOOD = 'DetachedWood';

    case INDOOR = 'Indoor';

    case BOX = 'Box';

    case FREESTANDING_PLASTIC = 'FreestandingPlastic';
}
