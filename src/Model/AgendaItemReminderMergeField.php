<?php

declare(strict_types=1);

/**
 * AgendaItemReminderMergeField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * AgendaItemReminderMergeField.
 *
 *
 */
enum AgendaItemReminderMergeField: string
{
    case ADDRESS = 'Address';

    case HOUSE_NUMBER = 'HouseNumber';

    case HOUSE_NUMBER_POSTFIX = 'HouseNumberPostfix';

    case CONTACT_ADDRESS = 'ContactAddress';

    case CONTACT_EMAIL_ADDRESS = 'ContactEmailAddress';

    case CONTACT_HOME_PHONE = 'ContactHomePhone';

    case CONTACT_MOBILE_PHONE = 'ContactMobilePhone';

    case EMPLOYEE_EMAIL_ADDRESS = 'EmployeeEmailAddress';

    case EMPLOYEE_NAME = 'EmployeeName';

    case EMPLOYEE_PHONE_WORK = 'EmployeePhoneWork';

    case END_DATE = 'EndDate';

    case END_DATE_TIME = 'EndDateTime';

    case END_TIME = 'EndTime';

    case FIRST_NAME = 'FirstName';

    case LAST_NAME = 'LastName';

    case MIDDLE_NAME = 'MiddleName';

    case NOTARY_ADDRESS = 'NotaryAddress';

    case NOTARY_EMAIL_ADDRESS = 'NotaryEmailAddress';

    case NOTARY_NAME = 'NotaryName';

    case NOTARY_PHONE_NUMBER = 'NotaryPhoneNumber';

    case PLACE = 'Place';

    case REALTOR_ACCOUNT_NUMBER = 'RealtorAccountNumber';

    case REALTOR_EMAIL_ADDRESS = 'RealtorEmailAddress';

    case REALTOR_NAME = 'RealtorName';

    case REALTOR_PHONE_MOBILE = 'RealtorPhoneMobile';

    case REALTOR_PHONE_NUMBER = 'RealtorPhoneNumber';

    case SALUTATION = 'Salutation';

    case SELLER_FIRST_NAME = 'SellerFirstName';

    case SELLER_LAST_NAME = 'SellerLastName';

    case SELLER_MIDDLE_NAME = 'SellerMiddleName';

    case START_DATE = 'StartDate';

    case START_DATE_TIME = 'StartDateTime';

    case START_TIME = 'StartTime';

    case STREET_NAME = 'StreetName';

    case STREET_NAME_WITHOUT_SPACES = 'StreetNameWithoutSpaces';

    case RELATION_DISPLAY_NAME = 'RelationDisplayName';

    case RELATION_SALUTATION = 'RelationSalutation';

    case ASSIGNMENT_DISPLAY_NAME = 'AssignmentDisplayName';

    case OFFICE_PHONE_NUMBER = 'OfficePhoneNumber';

    case OFFICE_EMAIL_ADDRESS = 'OfficeEmailAddress';

    case OFFICE_MOBILE_PHONE_NUMBER = 'OfficeMobilePhoneNumber';

    case FACEBOOK_ACCOUNT = 'FacebookAccount';

    case DAY_OF_MONTH = 'DayOfMonth';

    case MONTH = 'Month';

    case DAY_OF_WEEK = 'DayOfWeek';

    case YEAR = 'Year';
}
