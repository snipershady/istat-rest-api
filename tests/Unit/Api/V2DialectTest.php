<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Api;

use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;
use Istatrestapi\Api\V2Dialect;
use Istatrestapi\Http\MediaType;
use Istatrestapi\Model\ComponentValue;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Model\Observation;
use Istatrestapi\Model\Series;
use Istatrestapi\Parser\SeriesReader;
use Istatrestapi\Parser\V2DataParser;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityMode;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataDetail;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\References;
use Istatrestapi\Query\StructureDetail;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use Istatrestapi\Query\TimePeriod;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(V2Dialect::class)]
#[UsesClass(RestRequest::class)]
#[UsesClass(ComponentValue::class)]
#[UsesClass(DataSet::class)]
#[UsesClass(Observation::class)]
#[UsesClass(Series::class)]
#[UsesClass(V2DataParser::class)]
#[UsesClass(SeriesReader::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(AvailabilityQuery::class)]
#[UsesClass(DataKey::class)]
#[UsesClass(DataQuery::class)]
#[UsesClass(StructureQuery::class)]
#[UsesClass(TimePeriod::class)]
final class V2DialectTest extends TestCase
{
    public function testVersionMediaTypesAndParser(): void
    {
        $dialect = new V2Dialect();

        self::assertSame(ApiVersion::V2, $dialect->version());
        self::assertSame(MediaType::StructureJsonV2, $dialect->mediaType(ResponseKind::Structure));
        self::assertSame(MediaType::DataJsonV2, $dialect->mediaType(ResponseKind::Data));
        self::assertSame(MediaType::DataCsvV2, $dialect->mediaType(ResponseKind::DataCsv));
        self::assertInstanceOf(V2DataParser::class, $dialect->dataParser());
    }

    /**
     * @return iterable<string, array{StructureType, ArtefactReference, string}>
     */
    public static function structureProvider(): iterable
    {
        yield 'latest' => [StructureType::Codelist, new ArtefactReference('IT1', 'CL_ATECO_2007'), 'v2/structure/codelist/IT1/CL_ATECO_2007/~'];
        yield 'tutti' => [StructureType::Dataflow, new ArtefactReference('IT1', 'all', 'all'), 'v2/structure/dataflow/IT1/*/*'];
        yield 'versione esplicita' => [StructureType::DataStructure, new ArtefactReference('IT1', 'DCIS_POPRES1', '1.0'), 'v2/structure/datastructure/IT1/DCIS_POPRES1/1.0'];
        yield 'constraint' => [StructureType::ContentConstraint, new ArtefactReference('IT1', 'CC'), 'v2/structure/dataconstraint/IT1/CC/~'];
        yield 'categorisation' => [StructureType::Categorisation, new ArtefactReference('IT1', 'all'), 'v2/structure/categorisation/IT1/*/~'];
    }

    #[DataProvider('structureProvider')]
    public function testStructurePaths(StructureType $type, ArtefactReference $reference, string $expected): void
    {
        $request = new V2Dialect()->structure(new StructureQuery($type, $reference));

        self::assertSame($expected, $request->path);
        self::assertSame([], $request->parameters);
    }

    public function testStructureParameters(): void
    {
        $request = new V2Dialect()->structure(new StructureQuery(
            StructureType::Dataflow,
            new ArtefactReference('IT1', 'X'),
            StructureDetail::AllStubs,
            References::Descendants,
        ));

        self::assertSame(['detail' => 'allstubs', 'references' => 'descendants'], $request->parameters);
    }

    /**
     * @return iterable<string, array{DataKey, string}>
     */
    public static function keyProvider(): iterable
    {
        yield 'tutto' => [DataKey::all(), '*'];
        yield 'wildcard' => [DataKey::fromString('A.IT..9'), 'A.IT.*.9'];
        // ISTAT v2 non supporta chiavi multiple: le dimensioni con più codici vanno in wildcard (filtrate in refine()).
        yield 'multi-valore' => [DataKey::fromString('A.IT+ITC1.9+1.T'), 'A.*.*.T'];
    }

    #[DataProvider('keyProvider')]
    public function testDataKeys(DataKey $key, string $expected): void
    {
        $request = new V2Dialect()->data(new DataQuery(new ArtefactReference('IT1', 'DF'), $key));

        self::assertSame('v2/data/dataflow/IT1/DF/~/'.$expected, $request->path);
        self::assertSame([], $request->parameters);
    }

    public function testDataParameters(): void
    {
        $request = new V2Dialect()->data(new DataQuery(
            new ArtefactReference('IT1', '22_289_DF_DCIS_POPRES1_1', '1.0'),
            DataKey::fromString('A.IT'),
            startPeriod: '2020',
            endPeriod: '2024',
            firstNObservations: 1,
            lastNObservations: 2,
            detail: DataDetail::DataOnly,
            includeHistory: true,
        ));

        self::assertSame('v2/data/dataflow/IT1/22_289_DF_DCIS_POPRES1_1/1.0/A.IT', $request->path);
        self::assertSame(
            [
                'c[TIME_PERIOD]' => 'ge:2020',
                'firstNObservations' => '1',
                'lastNObservations' => '2',
                'attributes' => 'none',
                'includeHistory' => 'true',
            ],
            $request->parameters,
        );
    }

    /**
     * @return iterable<string, array{DataDetail, ?string, ?string, array<string, string>}>
     */
    public static function detailProvider(): iterable
    {
        yield 'solo serie' => [DataDetail::SeriesKeysOnly, '2020', null, ['c[TIME_PERIOD]' => 'ge:2020', 'attributes' => 'none', 'measures' => 'none']];
        // "le:" è ignorato da ISTAT v2: la fine del periodo si applica lato client.
        yield 'senza dati' => [DataDetail::NoData, null, '2024', ['measures' => 'none']];
    }

    /**
     * @param array<string, string> $expected
     */
    #[DataProvider('detailProvider')]
    public function testDetailAndOpenPeriods(DataDetail $detail, ?string $start, ?string $end, array $expected): void
    {
        $request = new V2Dialect()->data(new DataQuery(new ArtefactReference('IT1', 'DF'), null, $start, $end, detail: $detail));

        self::assertSame($expected, $request->parameters);
    }

    public function testRefineFiltersSeriesByMultiValueKeyAndObservationsByEndPeriod(): void
    {
        $dataSet = new DataSet('Popolazione', [
            $this->series('IT', '1', [['2023', '1'], ['2024', '2'], ['2025', '3']]),
            $this->series('IT', '9', [['2024', '4']]),
            $this->series('ITC1', '2', [['2024', '5']]),
            $this->series('ITC4', '1', [['2024', '6']]),
            $this->series('ITC1', '1', [['2025', '7']]),
            $this->series('ITC1', '1', []),
        ]);
        $query = new DataQuery(new ArtefactReference('IT1', 'DF'), DataKey::fromString('IT+ITC1.1+2'), endPeriod: '2024');

        $refined = new V2Dialect()->refine($query, $dataSet);

        self::assertSame('Popolazione', $refined->name);
        self::assertSame(['IT.1', 'ITC1.2', 'ITC1.1'], array_map(static fn (Series $series): string => $series->key(), $refined->series));
        self::assertSame(['2023' => 1.0, '2024' => 2.0], $refined->series[0]->toArray());
        self::assertSame([], $refined->series[2]->observations);
    }

    public function testRefineIsSkippedWhenServerFiltersAreEnough(): void
    {
        $dataSet = new DataSet('x', [$this->series('ITC4', '1', [['2030', '1']])]);
        $query = new DataQuery(new ArtefactReference('IT1', 'DF'), DataKey::fromString('IT.1'), startPeriod: '2020');

        self::assertSame($dataSet, new V2Dialect()->refine($query, $dataSet));
    }

    public function testAvailability(): void
    {
        $dialect = new V2Dialect();

        $default = $dialect->availability(new AvailabilityQuery(new ArtefactReference('IT1', 'DF')));
        $full = $dialect->availability(new AvailabilityQuery(
            new ArtefactReference('IT1', 'DF', '1.0'),
            DataKey::fromString('A.IT.'),
            'REF_AREA',
            AvailabilityMode::Exact,
            '2020',
        ));

        self::assertSame('v2/availability/dataflow/IT1/DF/~/*/*', $default->path);
        self::assertSame(['mode' => 'available'], $default->parameters);
        self::assertSame('v2/availability/dataflow/IT1/DF/1.0/A.IT.*/REF_AREA', $full->path);
        self::assertSame(['mode' => 'exact', 'c[TIME_PERIOD]' => 'ge:2020'], $full->parameters);
    }

    /**
     * @param list<array{string, string}> $values coppie [periodo, valore]
     */
    private function series(string $area, string $sex, array $values): Series
    {
        return new Series(
            ['REF_AREA' => new ComponentValue($area, $area), 'SEX' => new ComponentValue($sex, $sex)],
            [],
            array_map(static fn (array $pair): Observation => new Observation($pair[0], $pair[1]), $values),
        );
    }
}
