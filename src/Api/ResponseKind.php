<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

/**
 * Tipo di contenuto atteso in risposta, indipendente dalla versione dell'API.
 */
enum ResponseKind
{
    case Structure;
    case Data;
    case DataCsv;
}
