<?php

declare(strict_types=1);

/**
 * RoofType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * RoofType.
 *
 *
 */
enum RoofType: string
{
    case GABLE_ROOF = 'GableRoof';

    case FLAT_ROOF = 'FlatRoof';

    case PENT_ROOF = 'PentRoof';

    case MANSARD_ROOF = 'MansardRoof';

    case SIDE_GABLED_ROOF = 'SideGabledRoof';

    case COMPOSITE_ROOF = 'CompositeRoof';

    case HIP_ROOF = 'HipRoof';

    case PAVILION_ROOF = 'PavilionRoof';

    case ROOF_WITH_OWL_BOARDS = 'RoofWithOwlBoards';

    case HELM_ROOF = 'HelmRoof';

    case SAWTOOTH_ROOF = 'SawtoothRoof';

    case CANOPY_ROOF = 'CanopyRoof';

    case KAPMETPLAT = 'Kapmetplat';

    case VAULTED_ROOF = 'VaultedRoof';

    case CURVED = 'Curved';

    case SHELL_ROOF = 'ShellRoof';
}
