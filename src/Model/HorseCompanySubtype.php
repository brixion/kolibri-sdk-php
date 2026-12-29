<?php

declare(strict_types=1);

/**
 * HorseCompanySubtype - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * HorseCompanySubtype.
 *
 *
 */
enum HorseCompanySubtype: string
{
    case RIDING_SCHOOL = 'RidingSchool';

    case PENSION = 'Pension';

    case TRAINING_FARM = 'TrainingFarm';

    case OTHER = 'Other';

    case STUD_FARM = 'StudFarm';
}
