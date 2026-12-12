<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Parser;

use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\ComponentValue;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Model\Observation;
use Istatrestapi\Model\Series;
use Istatrestapi\Parser\SeriesReader;
use Istatrestapi\Parser\V1DataParser;
use Istatrestapi\Tests\Support\Fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(V1DataParser::class)]
#[CoversClass(SeriesReader::class)]
#[UsesClass(JsonNode::class)]
#[UsesClass(ResponseParseException::class)]
#[UsesClass(ComponentValue::class)]
#[UsesClass(DataSet::class)]
#[UsesClass(Observation::class)]
#[UsesClass(Series::class)]
final class V1DataParserTest extends TestCase
{
    public function testParsesRealPopulationData(): void
    {
        $dataSet = new V1DataParser()->parse(Fixture::load('data_popres1'));

        self::assertSame('Italy, regions, provinces', $dataSet->name);
        self::assertCount(8, $dataSet);

        $total = $dataSet->filter(['MARITAL_STATUS' => '99'])[0];
        self::assertSame('A.IT.JAN.9.TOTAL.99', $total->key());
        self::assertSame('Italy', $total->dimension('REF_AREA')?->name);
        self::assertSame(['FREQ', 'REF_AREA', 'DATA_TYPE', 'SEX', 'AGE', 'MARITAL_STATUS'], array_keys($total->dimensions));

        // Osservazioni ordinate per periodo, indici risolti sui valori di TIME_PERIOD.
        self::assertSame(['2025', '2026'], array_map(static fn (Observation $o): string => $o->period, $total->observations));
        $observed = $total->observation('2025');
        $estimated = $total->observation('2026');
        self::assertNotNull($observed);
        self::assertNotNull($estimated);
        self::assertSame(58943464.0, $observed->numericValue());
        self::assertSame([], $observed->attributes);
        self::assertSame('58942828', $estimated->value);
        self::assertSame('estimate data', $estimated->attributes['OBS_STATUS']->name);
        self::assertSame([], $total->attributes);
    }

    public function testResolvesDatasetLevelDimensionsSeriesAttributesAndNullValues(): void
    {
        $json = <<<'JSON'
            {"data":{
              "dataSets":[{"series":{
                "0":{"attributes":[0,null,5],"observations":{"0":[null],"1":["1.5",null]}},
                "1":{"observations":{}}
              }},{"action":"Information"}],
              "structure":{
                "dimensions":{
                  "dataset":[{"id":"FREQ","keyPosition":0,"values":[{"id":"A","name":"annuale"}]},{"id":"EMPTY","keyPosition":9,"values":[]}],
                  "series":[{"id":"REF_AREA","keyPosition":1,"values":[{"id":"IT","name":"Italia"},{"id":"ITC1"}]}],
                  "observation":[{"id":"TIME_PERIOD","values":[{"id":"2023"},{"id":"2022"}]}]
                },
                "attributes":{"series":[{"id":"UNIT_MEAS","values":[{"id":"N","name":"numero"}]},{"id":"X","values":[]}]}
              }
            }}
            JSON;

        $dataSet = new V1DataParser()->parse($json);

        self::assertSame('', $dataSet->name);
        self::assertCount(2, $dataSet);
        [$italy, $piemonte] = $dataSet->series;
        self::assertSame('A.IT', $italy->key());
        self::assertSame('A.ITC1', $piemonte->key());
        self::assertSame('ITC1', $piemonte->dimension('REF_AREA')?->name);
        self::assertSame('numero', $italy->attributes['UNIT_MEAS']->name);
        self::assertSame(['2022' => 1.5, '2023' => null], $italy->toArray());
        self::assertSame([], $piemonte->observations);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function malformedProvider(): iterable
    {
        $structure = '"structure":{"dimensions":{"series":[{"id":"A","values":[{"id":"x"}]}],"observation":[{"id":"T","values":[{"id":"2020"}]}]}}';

        yield 'senza dimensione di osservazione' => ['{"data":{"dataSets":[{"series":{}}],"structure":{"dimensions":{"series":[]}}}}'];
        yield 'chiave di lunghezza errata' => ['{"data":{"dataSets":[{"series":{"0:0":{}}}],'.$structure.'}}'];
        yield 'indice di dimensione fuori range' => ['{"data":{"dataSets":[{"series":{"3":{}}}],'.$structure.'}}'];
        yield 'indice di periodo fuori range' => ['{"data":{"dataSets":[{"series":{"0":{"observations":{"7":["1"]}}}}],'.$structure.'}}'];
    }

    #[DataProvider('malformedProvider')]
    public function testMalformedMessagesAreRejected(string $json): void
    {
        $this->expectException(ResponseParseException::class);

        new V1DataParser()->parse($json);
    }
}
