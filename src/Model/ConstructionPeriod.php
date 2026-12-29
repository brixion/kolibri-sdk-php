<?php

declare(strict_types=1);

/**
 * ConstructionPeriod - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ConstructionPeriod.
 *
 *
 */
enum ConstructionPeriod: string
{
    case BEFORE1906 = 'Before1906';

    case BETWEEN1906_AND1930 = 'Between1906And1930';

    case BETWEEN1931_AND1944 = 'Between1931And1944';

    case BETWEEN1945_AND1959 = 'Between1945And1959';

    case BETWEEN1960_AND1970 = 'Between1960And1970';

    case BETWEEN1971_AND1980 = 'Between1971And1980';

    case BETWEEN1981_AND1990 = 'Between1981And1990';

    case BETWEEN1991_AND2000 = 'Between1991And2000';

    case BETWEEN2001_AND2010 = 'Between2001And2010';

    case AFTER2010 = 'After2010';
}
