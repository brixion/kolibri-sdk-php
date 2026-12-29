<?php

declare(strict_types=1);

/**
 * DossierItemType - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * DossierItemType.
 *
 *
 */
enum DossierItemType: string
{
    case APPRAISAL_REPORT = 'AppraisalReport';

    case PROOF_OF_OWNERSHIP = 'ProofOfOwnership';

    case CADASTRAL_MESSAGE = 'CadastralMessage';

    case CADASTRAL_MAP = 'CadastralMap';

    case MEASUREMENT_REPORT = 'MeasurementReport';

    case LIST_OF_GOODS = 'ListOfGoods';

    case QUESTIONNAIRE = 'Questionnaire';

    case PROPERTY_VALUE_DECISION_AND_ASSESSMENTS = 'PropertyValueDecisionAndAssessments';

    case WARRANTY_CERTIFICATES_AND_CONTRACT_DOCUMENTS = 'WarrantyCertificatesAndContractDocuments';

    case APPARTMENT_RIGHT_DOCUMENTS = 'AppartmentRightDocuments';

    case BROCHURE = 'Brochure';

    case ENERGY_LABEL = 'EnergyLabel';

    case BUILDING_PLANS = 'BuildingPlans';

    case STRUCTURAL_INSPECTION_REPORT = 'StructuralInspectionReport';

    case OTHER_DOCUMENTS = 'OtherDocuments';

    case PERSONAL_DETAILS = 'PersonalDetails';
}
