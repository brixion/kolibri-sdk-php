<?php

declare(strict_types=1);

/**
 * FastfoodHospitalitySectorType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * FastfoodHospitalitySectorType.
 *
 *
 */
enum FastfoodHospitalitySectorType: string
{
    case SNACKBAR = 'Snackbar';

    case CAFETARIA_RESTARIA = 'CafetariaRestaria';

    case LUNCHROOM_SANDWICH_SHOP = 'LunchroomSandwichShop';

    case ICE_CREAM_PARLOR = 'IceCreamParlor';
}
