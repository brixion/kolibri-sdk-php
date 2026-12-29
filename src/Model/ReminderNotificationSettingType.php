<?php

declare(strict_types=1);

/**
 * ReminderNotificationSettingType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * ReminderNotificationSettingType.
 *
 *
 */
enum ReminderNotificationSettingType: string
{
    case BANK_GUARANTEE = 'BankGuarantee';

    case CONDITION = 'Condition';

    case CALL_AFTER_VIEWING = 'CallAfterViewing';

    case LET_KNOWN_SOMETHING = 'LetKnownSomething';

    case BIRTHDAYS = 'Birthdays';

    case RENTED_TO = 'RentedTo';

    case VALUATION = 'Valuation';
}
