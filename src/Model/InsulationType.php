<?php

declare(strict_types=1);

/**
 * InsulationType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * InsulationType.
 *
 *
 */
enum InsulationType: string
{
    case ROOF_INSULATION = 'RoofInsulation';

    case WALL_INSULATION = 'WallInsulation';

    case FLOOR_INSULATION = 'FloorInsulation';

    case FULLY_INSULATED = 'FullyInsulated';

    case CAVITY_WALL = 'CavityWall';

    case ANCHORLESS_CAVITY_WALL = 'AnchorlessCavityWall';

    case ECO_BUILDING = 'EcoBuilding';

    case DOUBLE_GLAZING = 'DoubleGlazing';

    case PARTIAL_DOUBLE_GLAZING = 'PartialDoubleGlazing';

    case SASH = 'Sash';

    case LARGELY_DOUBLE_GLAZING = 'LargelyDoubleGlazing';

    case TRIPLE_GLAZING = 'TripleGlazing';

    case CRACKING_SEAL = 'CrackingSeal';

    case HR_GLASS = 'HrGlass';
}
