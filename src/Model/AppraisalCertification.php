<?php

declare(strict_types=1);

/**
 * AppraisalCertification - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AppraisalCertification.
 *
 *
 */
enum AppraisalCertification: string
{
    case UNKNOWN = 'Unknown';

    case SCVM = 'Scvm';

    case VAST_GOED_CERT = 'VastGoedCert';
}
