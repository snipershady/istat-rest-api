<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

use Istatrestapi\Http\MediaType;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Parser\DataParserInterface;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\StructureQuery;

/**
 * Strategia che traduce le query (neutre rispetto alla versione) nella sintassi di una
 * versione dell'API SDMX REST e sceglie formati e parser corrispondenti.
 */
interface ApiDialectInterface
{
    public function version(): ApiVersion;

    public function structure(StructureQuery $query): RestRequest;

    public function data(DataQuery $query): RestRequest;

    public function availability(AvailabilityQuery $query): RestRequest;

    public function mediaType(ResponseKind $kind): MediaType;

    public function dataParser(): DataParserInterface;

    /**
     * Applica lato client i filtri della query che il server non è in grado di eseguire.
     */
    public function refine(DataQuery $query, DataSet $dataSet): DataSet;
}
