<?php

declare(strict_types=1);

/**
 * MessageType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * MessageType.
 *
 *
 */
enum MessageType: string
{
    case BACK_OFFICE = 'BackOffice';

    case CONNECTOR = 'Connector';

    case SUPPORT = 'Support';

    case MEMBER = 'Member';

    case SEARCH_PROFILE = 'SearchProfile';

    case CONTACT_ME = 'ContactMe';

    case BOOK_A_VISIT = 'BookAVisit';

    case DOWNLOAD_BROCHURE = 'DownloadBrochure';

    case OFFER_LISTING = 'OfferListing';

    case FAILED_PUBLICATION = 'FailedPublication';

    case SUCCESSFUL_PUBLICATION = 'SuccessfulPublication';

    case MEMBER_DELETED = 'MemberDeleted';

    case PERSONAL = 'Personal';

    case COMPANY = 'Company';

    case CONTACT_FORM = 'ContactForm';

    case DOCUMENT_SIGNED = 'DocumentSigned';

    case DOCUMENT_SIGN_DECLINED = 'DocumentSignDeclined';

    case SIGN_DOCUMENT_EXPIRED = 'SignDocumentExpired';
}
