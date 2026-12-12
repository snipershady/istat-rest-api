<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Api;

use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;
use Istatrestapi\Api\V1Dialect;
use Istatrestapi\Api\V2Dialect;
use Istatrestapi\Http\MediaType;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Parser\SeriesReader;
use Istatrestapi\Parser\V1DataParser;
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
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(V1Dialect::class)]
#[CoversClass(ApiVersion::class)]
#[CoversClass(RestRequest::class)]
#[UsesClass(V2Dialect::class)]
#[UsesClass(DataSet::class)]
#[UsesClass(V1DataParser::class)]
#[UsesClass(V2DataParser::class)]
#[UsesClass(SeriesReader::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(AvailabilityQuery::class)]
#[UsesClass(DataKey::class)]
#[UsesClass(DataQuery::class)]
#[UsesClass(StructureQuery::class)]
#[UsesClass(TimePeriod::class)]
final class V1DialectTest extends TestCase
{
    public function testVersionAndFactory(): void
    {
        self::assertSame(ApiVersion::V1, new V1Dialect()->version());
        self::assertInstanceOf(V1Dialect::class, ApiVersion::V1->dialect());
        self::assertInstanceOf(V2Dialect::class, ApiVersion::V2->dialect());
        self::assertInstanceOf(V1DataParser::class, new V1Dialect()->dataParser());
    }

    public function testMediaTypes(): void
    {
        $dialect = new V1Dialect();

        self::assertSame(MediaType::StructureJson, $dialect->mediaType(ResponseKind::Structure));
        self::assertSame(MediaType::DataJson, $dialect->mediaType(ResponseKind::Data));
        self::assertSame(MediaType::DataCsv, $dialect->mediaType(ResponseKind::DataCsv));
    }

    public function testStructure(): void
    {
        $dialect = new V1Dialect();

        $plain = $dialect->structure(new StructureQuery(StructureType::Codelist, new ArtefactReference('IT1', 'CL_ATECO_2007')));
        $full = $dialect->structure(new StructureQuery(
            StructureType::Dataflow,
            new ArtefactReference('IT1', '22_289', '1.0'),
            StructureDetail::ReferenceStubs,
            References::Children,
        ));

        self::assertSame('codelist/IT1/CL_ATECO_2007/latest', $plain->path);
        self::assertSame(
            'categorisation/IT1/all/latest',
            $dialect->structure(new StructureQuery(StructureType::Categorisation, new ArtefactReference('IT1', 'all')))->path,
        );
        self::assertSame([], $plain->parameters);
        self::assertSame('dataflow/IT1/22_289/1.0', $full->path);
        self::assertSame(['detail' => 'referencestubs', 'references' => 'children'], $full->parameters);
    }

    public function testData(): void
    {
        $dialect = new V1Dialect();

        $minimal = $dialect->data(new DataQuery(new ArtefactReference('IT1', '22_289_DF_DCIS_POPRES1_1')));
        $full = $dialect->data(new DataQuery(
            new ArtefactReference('IT1', '22_289_DF_DCIS_POPRES1_1', '1.0'),
            DataKey::fromString('A.IT+ITC1.JAN.9.TOTAL.'),
            startPeriod: '2020',
            endPeriod: '2024-Q4',
            firstNObservations: 1,
            lastNObservations: 2,
            detail: DataDetail::DataOnly,
            includeHistory: true,
        ));

        self::assertSame('data/IT1,22_289_DF_DCIS_POPRES1_1/all', $minimal->path);
        self::assertSame([], $minimal->parameters);
        self::assertSame('data/IT1,22_289_DF_DCIS_POPRES1_1,1.0/A.IT+ITC1.JAN.9.TOTAL.', $full->path);
        self::assertSame(
            [
                'startPeriod' => '2020',
                'endPeriod' => '2024-Q4',
                'firstNObservations' => '1',
                'lastNObservations' => '2',
                'detail' => 'dataonly',
                'includeHistory' => 'true',
            ],
            $full->parameters,
        );
    }

    public function testRefineReturnsDataSetUnchanged(): void
    {
        $dataSet = new DataSet('x', []);
        $query = new DataQuery(new ArtefactReference('IT1', 'DF'), DataKey::fromString('A.IT+ITC1'), endPeriod: '2024');

        self::assertSame($dataSet, new V1Dialect()->refine($query, $dataSet));
    }

    public function testAvailability(): void
    {
        $dialect = new V1Dialect();

        $default = $dialect->availability(new AvailabilityQuery(new ArtefactReference('IT1', 'DF')));
        $full = $dialect->availability(new AvailabilityQuery(
            new ArtefactReference('IT1', 'DF'),
            DataKey::fromString('A.IT'),
            'REF_AREA',
            AvailabilityMode::Exact,
            '2020',
            '2024',
        ));

        self::assertSame('availableconstraint/IT1,DF/all/all/all', $default->path);
        self::assertSame(['mode' => 'available'], $default->parameters);
        self::assertSame('availableconstraint/IT1,DF/A.IT/all/REF_AREA', $full->path);
        self::assertSame(['mode' => 'exact', 'startPeriod' => '2020', 'endPeriod' => '2024'], $full->parameters);
    }
}
