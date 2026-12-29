<?php

declare(strict_types=1);

/**
 * ApartmentSort - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ApartmentSort.
 *
 *
 */
enum ApartmentSort: string
{
    case UPSTAIRS_APARTMENT = 'UpstairsApartment';

    case GROUND_FLOOR_APARTMENT = 'GroundFloorApartment';

    case MAISONETTE = 'Maisonette';

    case GALLERY_FLAT = 'GalleryFlat';

    case PORTICO_FLAT = 'PorticoFlat';

    case UPSTAIRS_GROUND_FLOOR_APARTMENT = 'UpstairsGroundFloorApartment';

    case PENTHOUSE = 'Penthouse';

    case PORCH_APARTMENT = 'PorchApartment';

    case STUDENT_ROOM = 'StudentRoom';

    case DOUBLE_GROUND_FLOOR_APARTMENT = 'DoubleGroundFloorApartment';

    case MEZZANINE = 'Mezzanine';

    case MODERN_APARTMENT = 'ModernApartment';

    case SOVIET_STYLE_APARTMENT = 'SovietStyleApartment';

    case ITALIAN_YARD_APARTMENT = 'ItalianYardApartment';
}
