<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;

/**
 * Query SDMX neutra rispetto alla versione dell'API: è il dialetto a tradurla in path e parametri.
 */
interface QueryInterface
{
    public function toRequest(ApiDialectInterface $dialect): RestRequest;

    /**
     * Tipo di risposta prodotto di default dalla query.
     */
    public function responseKind(): ResponseKind;
}
