<?php

declare(strict_types=1);

/**
 * GenericAssignmentCategoryType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * GenericAssignmentCategoryType.
 *
 *
 */
enum GenericAssignmentCategoryType: string
{
    case USER_CREATED = 'UserCreated';

    case APPRAISAL = 'Appraisal';

    case VALUATIONS = 'Valuations';

    case OTHER = 'Other';

    case INTERNAL = 'Internal';

    case STAFF = 'Staff';

    case MARKETING_AND_COMMUNICATION = 'MarketingAndCommunication';

    case EVENTS = 'Events';

    case MANAGEMENT = 'Management';

    case COMPLIANCE_AND_LEGAL = 'ComplianceAndLegal';

    case STRATEGY_AND_PLANNING = 'StrategyAndPlanning';

    case TECHNOLOGY_AND_IT = 'TechnologyAndIt';

    case SUPPLIERS_AND_PARTNERS = 'SuppliersAndPartners';

    case TRAINING_AND_EDUCATION = 'TrainingAndEducation';

    case COMPLAINTS_AND_DISPUTES = 'ComplaintsAndDisputes';
}
