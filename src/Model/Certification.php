<?php

declare(strict_types=1);

/**
 * Certification - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * Certification.
 *
 *
 */
enum Certification: string
{
    case ADAPTED_PROPERTY = 'AdaptedProperty';

    case POLICE = 'Police';

    case FIRE_SAFETY = 'FireSafety';

    case GENERAL_HOME_INSPECTION = 'GeneralHomeInspection';

    case ENERGY_PERFORMANCE_CERTIFICATE = 'EnergyPerformanceCertificate';

    case BUILDING_INSPECTION = 'BuildingInspection';

    case HOME_WARRANTY = 'HomeWarranty';

    case HOME_WARRANTY_CERTIFICATE = 'HomeWarrantyCertificate';

    case SECURITY = 'Security';

    case CERTIFICATE_OF_OCCUPANCY = 'CertificateOfOccupancy';

    case ENERGY_LABEL = 'EnergyLabel';

    case NEIGHBORHOOD_WATCH = 'NeighborhoodWatch';

    case STAIRWELL_LOCKED = 'StairwellLocked';

    case SECURITY_GUARD = 'SecurityGuard';

    case SECURITY_SYSTEM = 'SecuritySystem';

    case SECURITY_DOOR = 'SecurityDoor';

    case VIDEO_CAMERA = 'VideoCamera';

    case MEASUREMENT_CERTIFICATE = 'MeasurementCertificate';
}
