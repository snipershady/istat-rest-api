<?php

declare(strict_types=1);

namespace Istatrestapi;

use InvalidArgumentException;
use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Classification\AtecoCodes;
use Istatrestapi\Classification\Territories;
use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Exception\HttpErrorException;
use Istatrestapi\Exception\NotFoundException;
use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Exception\TransportException;
use Istatrestapi\Http\MediaType;
use Istatrestapi\Http\SdmxHttpClient;
use Istatrestapi\Model\AvailableValues;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Model\Dataflow;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Model\DataStructure;
use Istatrestapi\Parser\StructureParser;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\QueryInterface;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * Punto d'ingresso della libreria: interroga i web service SDMX REST dell'ISTAT.
 *
 * Le risposte di ISTAT possono richiedere minuti: configurare il client PSR-18 con un timeout
 * adeguato (es. 600 s) e, per uso ripetuto, avvolgerlo in RateLimitedHttpClient.
 */
final readonly class IstatClient
{
    private SdmxHttpClient $http;

    private ApiDialectInterface $dialect;

    private StructureParser $structureParser;

    /**
     * La versione dell'API (v1/v2) si sceglie in ClientConfig::$apiVersion.
     */
    public function __construct(
        ClientInterface $httpClient,
        RequestFactoryInterface $requestFactory,
        private ClientConfig $config = new ClientConfig(),
    ) {
        $this->dialect = $config->apiVersion->dialect();
        $this->http = new SdmxHttpClient($httpClient, $requestFactory, $config, $this->dialect);
        $this->structureParser = new StructureParser();
    }

    /**
     * Elenco di tutti i dataflow pubblicati dall'agenzia configurata.
     *
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     *
     * @return list<Dataflow>
     */
    public function dataflows(): array
    {
        return $this->structureParser->parseDataflows(
            $this->fetchStructure(StructureType::Dataflow, 'all', ArtefactReference::LATEST),
        );
    }

    /**
     * @throws InvalidArgumentException                                                       se id o versione non sono validi
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function dataflow(string $id, string $version = ArtefactReference::LATEST): Dataflow
    {
        $dataflows = $this->structureParser->parseDataflows($this->fetchStructure(StructureType::Dataflow, $id, $version));

        return $dataflows[0] ?? throw NotFoundException::forArtefact(StructureType::Dataflow->value, $id);
    }

    /**
     * @throws InvalidArgumentException                                                       se id o versione non sono validi
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function dataStructure(string $id, string $version = ArtefactReference::LATEST): DataStructure
    {
        $structures = $this->structureParser->parseDataStructures(
            $this->fetchStructure(StructureType::DataStructure, $id, $version),
        );

        return $structures[0] ?? throw NotFoundException::forArtefact(StructureType::DataStructure->value, $id);
    }

    /**
     * Data Structure Definition referenziata dal dataflow.
     *
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function dataStructureOf(Dataflow $dataflow): DataStructure
    {
        $reference = $dataflow->structure
            ?? throw NotFoundException::forArtefact(StructureType::DataStructure->value, $dataflow->id());

        return $this->dataStructure($reference->id, $reference->version);
    }

    /**
     * @throws InvalidArgumentException                                                       se id o versione non sono validi
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function codelist(KnownCodelist|string $id, string $version = ArtefactReference::LATEST): Codelist
    {
        $id = $id instanceof KnownCodelist ? $id->value : $id;
        $codelists = $this->structureParser->parseCodelists($this->fetchStructure(StructureType::Codelist, $id, $version));

        return $codelists[0] ?? throw NotFoundException::forArtefact(StructureType::Codelist->value, $id);
    }

    /**
     * Codelist territoriale (comuni, province, regioni...).
     *
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function territories(): Territories
    {
        return new Territories($this->codelist(KnownCodelist::Territory));
    }

    /**
     * Classificazione ATECO 2007.
     *
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function ateco(): AtecoCodes
    {
        return new AtecoCodes($this->codelist(KnownCodelist::Ateco2007));
    }

    /**
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function data(DataQuery $query): DataSet
    {
        return $this->dialect->refine($query, $this->dialect->dataParser()->parse($this->http->fetch($query)));
    }

    /**
     * Dati in formato SDMX-CSV, restituiti così come prodotti dal servizio.
     *
     * In v2 il CSV non viene rifinito lato client: con più codici per dimensione o con endPeriod
     * può contenere più righe di quelle richieste (vedi V2Dialect).
     *
     * @throws TransportException|HttpErrorException|NotFoundException
     */
    public function dataCsv(DataQuery $query): string
    {
        return $this->http->fetch($query, $this->dialect->mediaType(ResponseKind::DataCsv));
    }

    /**
     * Valori effettivamente presenti per ciascuna dimensione del dataflow (eventualmente filtrato).
     *
     * @throws InvalidArgumentException                                                       se id o chiave non sono validi
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function availableValues(string $dataflowId, ?DataKey $key = null): AvailableValues
    {
        return $this->availability(new AvailabilityQuery($this->reference($dataflowId), $key));
    }

    /**
     * @throws TransportException|HttpErrorException|NotFoundException|ResponseParseException
     */
    public function availability(AvailabilityQuery $query): AvailableValues
    {
        return $this->structureParser->parseAvailableValues($this->http->fetch($query));
    }

    /**
     * Esegue una query arbitraria e restituisce il corpo grezzo.
     *
     * @param MediaType|null $accept formato richiesto; null = JSON della versione API configurata
     *
     * @throws TransportException|HttpErrorException|NotFoundException
     */
    public function raw(QueryInterface $query, ?MediaType $accept = null): string
    {
        return $this->http->fetch($query, $accept);
    }

    /**
     * URL completo che verrebbe invocato per la query (utile per debug o cache).
     */
    public function uriFor(QueryInterface $query): string
    {
        return $this->http->buildUri($query);
    }

    /**
     * Riferimento a un artefatto dell'agenzia configurata.
     *
     * @throws InvalidArgumentException
     */
    public function reference(string $id, string $version = ArtefactReference::LATEST): ArtefactReference
    {
        return new ArtefactReference($this->config->agencyId, $id, $version);
    }

    /**
     * @throws InvalidArgumentException
     * @throws TransportException|HttpErrorException|NotFoundException
     */
    private function fetchStructure(StructureType $type, string $id, string $version): string
    {
        return $this->http->fetch(new StructureQuery($type, $this->reference($id, $version)));
    }
}
