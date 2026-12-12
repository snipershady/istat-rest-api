<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit;

use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Api\RestRequest;
use Istatrestapi\Api\V1Dialect;
use Istatrestapi\Api\V2Dialect;
use Istatrestapi\Classification\AtecoCodes;
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Classification\Territories;
use Istatrestapi\Classification\TerritoryLevel;
use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Exception\NotFoundException;
use Istatrestapi\Http\MediaType;
use Istatrestapi\Http\SdmxHttpClient;
use Istatrestapi\IstatClient;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\KnownCodelist;
use Istatrestapi\Model\Annotated;
use Istatrestapi\Model\Annotation;
use Istatrestapi\Model\AvailableValues;
use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Model\Component;
use Istatrestapi\Model\ComponentValue;
use Istatrestapi\Model\Dataflow;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Model\DataStructure;
use Istatrestapi\Model\Observation;
use Istatrestapi\Model\Series;
use Istatrestapi\Parser\SeriesReader;
use Istatrestapi\Parser\StructureParser;
use Istatrestapi\Parser\V1DataParser;
use Istatrestapi\Parser\V2DataParser;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use Istatrestapi\Query\TimePeriod;
use Istatrestapi\Tests\Support\FakeHttpClient;
use Istatrestapi\Tests\Support\Fixture;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(IstatClient::class)]
#[CoversClass(KnownCodelist::class)]
#[UsesClass(AtecoCodes::class)]
#[UsesClass(AtecoLevel::class)]
#[UsesClass(Territories::class)]
#[UsesClass(TerritoryLevel::class)]
#[UsesClass(ClientConfig::class)]
#[UsesClass(NotFoundException::class)]
#[UsesClass(SdmxHttpClient::class)]
#[UsesClass(JsonNode::class)]
#[UsesClass(Annotated::class)]
#[UsesClass(Annotation::class)]
#[UsesClass(AvailableValues::class)]
#[UsesClass(Code::class)]
#[UsesClass(Codelist::class)]
#[UsesClass(Component::class)]
#[UsesClass(ComponentValue::class)]
#[UsesClass(Dataflow::class)]
#[UsesClass(DataSet::class)]
#[UsesClass(DataStructure::class)]
#[UsesClass(Observation::class)]
#[UsesClass(Series::class)]
#[UsesClass(V1DataParser::class)]
#[UsesClass(SeriesReader::class)]
#[UsesClass(V2DataParser::class)]
#[UsesClass(ApiVersion::class)]
#[UsesClass(RestRequest::class)]
#[UsesClass(V1Dialect::class)]
#[UsesClass(V2Dialect::class)]
#[UsesClass(StructureParser::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(AvailabilityQuery::class)]
#[UsesClass(DataKey::class)]
#[UsesClass(DataQuery::class)]
#[UsesClass(StructureQuery::class)]
#[UsesClass(TimePeriod::class)]
final class IstatClientTest extends TestCase
{
    private const string BASE = 'https://esploradati.istat.it/SDMXWS/rest/';

    private FakeHttpClient $http;

    private IstatClient $client;

    #[Override]
    protected function setUp(): void
    {
        $this->http = new FakeHttpClient();
        $this->client = new IstatClient($this->http, new Psr17Factory());
    }

    public function testDataflows(): void
    {
        $this->respondWith(Fixture::load('dataflows'));

        self::assertCount(3, $this->client->dataflows());
        $this->assertLastUri('dataflow/IT1/all/latest');
    }

    public function testDataflow(): void
    {
        $this->respondWith(Fixture::load('dataflows'));

        self::assertSame('101_1015', $this->client->dataflow('101_1015', '1.0')->id());
        $this->assertLastUri('dataflow/IT1/101_1015/1.0');
    }

    public function testDataStructureOfDataflow(): void
    {
        $this->respondWith(Fixture::load('dataflows'), Fixture::load('datastructure_popres1'));

        $dataflow = $this->client->dataflows()[2];
        $structure = $this->client->dataStructureOf($dataflow);

        self::assertSame('DCIS_POPRES1', $structure->reference->id);
        $this->assertLastUri('datastructure/IT1/DCIS_POPRES1/1.0');
    }

    public function testDataStructureOfDataflowWithoutStructure(): void
    {
        $this->expectException(NotFoundException::class);

        $this->client->dataStructureOf(new Dataflow(new ArtefactReference('IT1', 'X'), 'x', [], null));
    }

    public function testCodelistByEnumOrString(): void
    {
        $this->respondWith(Fixture::load('codelist_ateco2007'), Fixture::load('codelist_ateco2007'));

        self::assertSame('CL_ATECO_2007', $this->client->codelist(KnownCodelist::Ateco2007)->reference->id);
        $this->assertLastUri('codelist/IT1/CL_ATECO_2007/latest');
        $this->client->codelist('CL_ATECO_2007', '1.0');
        $this->assertLastUri('codelist/IT1/CL_ATECO_2007/1.0');
    }

    public function testTerritoriesAndAteco(): void
    {
        $this->respondWith(Fixture::load('codelist_itter107'), Fixture::load('codelist_ateco2007'));

        self::assertCount(5, $this->client->territories()->municipalities());
        $this->assertLastUri('codelist/IT1/CL_ITTER107/latest');
        self::assertSame(['A', 'C'], array_map(static fn (Code $code): string => $code->id, $this->client->ateco()->sections()));
        $this->assertLastUri('codelist/IT1/CL_ATECO_2007/latest');
    }

    public function testEmptyStructureResponsesRaiseNotFound(): void
    {
        $empty = '{"data":{}}';
        $calls = [
            fn (): Dataflow => $this->client->dataflow('X'),
            fn (): DataStructure => $this->client->dataStructure('X'),
            fn (): Codelist => $this->client->codelist('X'),
        ];
        foreach ($calls as $call) {
            $this->respondWith($empty);
            try {
                $call();
                self::fail('NotFoundException attesa');
            } catch (NotFoundException $notFoundException) {
                self::assertStringContainsString('"X"', $notFoundException->getMessage());
            }
        }
    }

    public function testDataAsJsonAndCsv(): void
    {
        $this->respondWith(Fixture::load('data_popres1'), "DATAFLOW,FREQ\nIT1:X(1.0),A\n");
        $query = new DataQuery($this->client->reference('22_289_DF_DCIS_POPRES1_1'), DataKey::fromString('A.IT.JAN.9.TOTAL.'), lastNObservations: 2);

        self::assertCount(8, $this->client->data($query));
        self::assertSame(MediaType::DataJson->value, $this->http->lastRequest()->getHeaderLine('Accept'));
        self::assertSame("DATAFLOW,FREQ\nIT1:X(1.0),A\n", $this->client->dataCsv($query));
        self::assertSame(MediaType::DataCsv->value, $this->http->lastRequest()->getHeaderLine('Accept'));
        $this->assertLastUri('data/IT1,22_289_DF_DCIS_POPRES1_1/A.IT.JAN.9.TOTAL.?lastNObservations=2');
    }

    public function testAvailableValues(): void
    {
        $this->respondWith(Fixture::load('availability_popres1'));

        $values = $this->client->availableValues('22_289_DF_DCIS_POPRES1_1', DataKey::fromString('A.IT'));

        self::assertSame(['JAN'], $values->for('DATA_TYPE'));
        $this->assertLastUri('availableconstraint/IT1,22_289_DF_DCIS_POPRES1_1/A.IT/all/all?mode=available');
    }

    public function testRawAndUriFor(): void
    {
        $this->respondWith('<xml/>');
        $query = new StructureQuery(StructureType::ConceptScheme, $this->client->reference('CROSS_DOMAIN', '1.0'));

        self::assertSame('<xml/>', $this->client->raw($query, MediaType::StructureXml));
        self::assertSame(self::BASE.'conceptscheme/IT1/CROSS_DOMAIN/1.0', $this->client->uriFor($query));
    }

    public function testV2UsesV2PathsAndFormats(): void
    {
        $client = new IstatClient($this->http, new Psr17Factory(), new ClientConfig(apiVersion: ApiVersion::V2));
        $this->respondWith(
            Fixture::load('v2_codelist_ateco2007'),
            Fixture::load('v2_dataflow_popres1'),
            Fixture::load('v2_datastructure_popres1'),
            Fixture::load('v2_availability_empty'),
            'csv',
        );

        self::assertSame('coltivazione di cereali (escluso il riso), legumi da granella e semi oleosi', $client->ateco()->find('01.11')?->nameIn('it'));
        $this->assertLastUri('v2/structure/codelist/IT1/CL_ATECO_2007/~');
        self::assertSame(MediaType::StructureJsonV2->value, $this->http->lastRequest()->getHeaderLine('Accept'));

        $dataflow = $client->dataflow('22_289_DF_DCIS_POPRES1_1');
        self::assertSame('Italia, regioni, province', $dataflow->nameIn('it'));
        $structure = $client->dataStructureOf($dataflow);
        self::assertSame(['FREQ', 'REF_AREA', 'DATA_TYPE', 'SEX', 'AGE', 'MARITAL_STATUS'], $structure->dimensionIds());
        $this->assertLastUri('v2/structure/datastructure/IT1/DCIS_POPRES1/1.0');

        self::assertSame([], $client->availableValues('22_289_DF_DCIS_POPRES1_1')->componentIds());
        $this->assertLastUri('v2/availability/dataflow/IT1/22_289_DF_DCIS_POPRES1_1/~/*/*?mode=available');

        self::assertSame('csv', $client->dataCsv(new DataQuery($dataflow->reference, lastNObservations: 1)));
        self::assertSame(MediaType::DataCsvV2->value, $this->http->lastRequest()->getHeaderLine('Accept'));
        $this->assertLastUri('v2/data/dataflow/IT1/22_289_DF_DCIS_POPRES1_1/1.0/*?lastNObservations=1');
    }

    public function testV2DataIsRefinedClientSide(): void
    {
        $client = new IstatClient($this->http, new Psr17Factory(), new ClientConfig(apiVersion: ApiVersion::V2));
        $this->respondWith(Fixture::load('v2_data_popres1'));

        $dataSet = $client->data(new DataQuery(
            $client->reference('22_289_DF_DCIS_POPRES1_1'),
            DataKey::fromString('A.IT.JAN.9.TOTAL.1+99'),
            endPeriod: '2025',
        ));

        // Il server riceve la dimensione multi-valore in wildcard e nessun filtro "le:"...
        $this->assertLastUri('v2/data/dataflow/IT1/22_289_DF_DCIS_POPRES1_1/~/A.IT.JAN.9.TOTAL.*');
        // ...e la libreria restituisce solo le serie e i periodi richiesti.
        self::assertSame(['A.IT.JAN.9.TOTAL.1', 'A.IT.JAN.9.TOTAL.99'], array_map(static fn (Series $series): string => $series->key(), $dataSet->series));
        self::assertSame(['2025' => 58943464.0], $dataSet->series[1]->toArray());
    }

    public function testCustomAgency(): void
    {
        $client = new IstatClient($this->http, new Psr17Factory(), new ClientConfig(agencyId: 'ESTAT'));

        self::assertSame('ESTAT', $client->reference('X')->agencyId);
    }

    private function respondWith(string ...$bodies): void
    {
        foreach ($bodies as $body) {
            $this->http->willReturn(new Response(200, [], $body));
        }
    }

    private function assertLastUri(string $expected): void
    {
        self::assertSame(self::BASE.$expected, (string) $this->http->lastRequest()->getUri());
    }
}
