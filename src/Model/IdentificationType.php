<?php

declare(strict_types=1);

/**
 * IdentificationType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * IdentificationType.
 *
 *
 */
enum IdentificationType: string
{
    case UNKNOWN = 'Unknown';

    case PASSPORT = 'Passport';

    case IDENTITY_CARD = 'IdentityCard';

    case DRIVER_LICENSE = 'DriverLicense';

    case RESIDENCE_DOCUMENT = 'ResidenceDocument';

    case REFUGEE_PASSPORT = 'RefugeePassport';

    case STRANGER_PASSPORT = 'StrangerPassport';

    case FOREIGN_PASSPORT = 'ForeignPassport';

    case ELECTRONIC_W_DOCUMENT = 'ElectronicWDocument';

    case FOREIGN_IDENTITY_CARD = 'ForeignIdentityCard';
}
