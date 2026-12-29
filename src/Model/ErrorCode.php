<?php

declare(strict_types=1);

/**
 * ErrorCode - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ErrorCode.
 *
 *
 */
enum ErrorCode: string
{
    case OTHER = 'Other';

    case NOT_FOUND = 'NotFound';

    case INVALID_MODEL_STATE = 'InvalidModelState';

    case BROKEN_BUSINESS_RULES = 'BrokenBusinessRules';

    case UNAUTHORIZED_DATA_ACCESS = 'UnauthorizedDataAccess';

    case NO_PERMISSION = 'NoPermission';

    case NO_CONSENT = 'NoConsent';

    case NULL_MODEL_STATE = 'NullModelState';

    case USER_UNKNOWN = 'UserUnknown';

    case BLOB_ALREADY_EXISTS = 'BlobAlreadyExists';

    case BAD_REQUEST = 'BadRequest';
}
