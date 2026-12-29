<?php

declare(strict_types=1);

/**
 * CadastralLotSize - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CadastralLotSize.
 *
 *
 */
enum CadastralLotSize: string
{
    case PERPETUAL_LEASE = 'PerpetualLease';

    case CONDOMINIUM = 'Condominium';

    case MEMBERSHIP_RIGHTS = 'MembershipRights';

    case ENTIRE_LOT = 'EntireLot';

    case PARTIAL_LOT = 'PartialLot';
}
