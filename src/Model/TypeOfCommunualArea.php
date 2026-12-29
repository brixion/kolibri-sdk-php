<?php

declare(strict_types=1);

/**
 * TypeOfCommunualArea - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * TypeOfCommunualArea.
 *
 *
 */
enum TypeOfCommunualArea: string
{
    case CAFETERIA = 'Cafeteria';

    case CONFERENCE_ROOM = 'ConferenceRoom';

    case PANTRY = 'Pantry';

    case RECEPTION = 'Reception';

    case SANITARY = 'Sanitary';
}
