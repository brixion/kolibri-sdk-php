<?php

declare(strict_types=1);

/**
 * CadastreOrderByField - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

/**
 * CadastreOrderByField.
 *
 * Order Cadastre search results by the field indicated by CadastreOrderByField.
 */
enum CadastreOrderByField: string
{
    case CREATION_DATE_TIME = 'CreationDateTime';
}
