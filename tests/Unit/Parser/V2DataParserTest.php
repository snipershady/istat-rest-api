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
use Istatrestapi\Parser\V2DataParser;
use Istatrestapi\Tests\Support\Fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(V2DataParser::class)]
#[UsesClass(SeriesReader::class)]
#[UsesClass(JsonNode::class)]
#[UsesClass(ResponseParseException::class)]
#[UsesClass(ComponentValue::class)]
#[UsesClass(DataSet::class)]
#[UsesClass(Observation::class)]
#[UsesClass(Series::class)]
final class V2DataParserTest extends TestCase
{
    public function testParsesRealPopulationData(): void
    {
        $dataSet = new V2DataParser()->parse(Fixture::load('v2_data_popres1'));

        self::assertSame('Italy, regions, provinces', $dataSet->name);
        self::assertCount(8, $dataSet);
        $total = $dataSet->filter(['MARITAL_STATUS' => '99'])[0];
        self::assertSame('A.IT.JAN.9.TOTAL.99', $total->key());

        $estimated = $total->observation('2026');
        self::assertNotNull($estimated);
        // In SDMX-JSON 2.0 i valori sono numerici: vengono esposti come stringa come in v1.
        self::assertSame('58942828', $estimated->value);
        self::assertSame(58942828.0, $estimated->numericValue());
        self::assertSame('estimate data', $estimated->attributes['OBS_STATUS']->name);
    }

    public function testMultipleMeasuresAndStructureIndex(): void
    {
        $json = <<<'JSON'
            {"data":{
              "structures":[
                {"name":"ignorata","dimensions":{"series":[],"observation":[{"id":"T","values":[]}]}},
                {"name":"seconda","dimensions":{
                    "dataSet":[{"id":"FREQ","keyPosition":0,"values":[{"id":"A"}]}],
                    "series":[{"id":"REF_AREA","keyPosition":1,"values":[{"id":"IT"}]}],
                    "observation":[{"id":"TIME_PERIOD","values":[{"id":"2024"}]}]},
                 "measures":{"observation":[{"id":"OBS_VALUE"},{"id":"OBS_VALUE2"}]},
                 "attributes":{"observation":[{"id":"OBS_STATUS","values":[{"id":"e","name":"stima"}]}]}}
              ],
              "dataSets":[{"structure":1,"series":{"0":{"observations":{"0":[12.5,99,0]}}}}]
            }}
            JSON;

        $dataSet = new V2DataParser()->parse($json);

        self::assertSame('ignorata', $dataSet->name);
        $observation = $dataSet->series[0]->observations[0];
        self::assertSame('A.IT', $dataSet->series[0]->key());
        self::assertSame('12.5', $observation->value);
        self::assertSame('stima', $observation->attributes['OBS_STATUS']->name);
    }

    public function testEmptyMessage(): void
    {
        $dataSet = new V2DataParser()->parse('{"data":{}}');

        self::assertSame('', $dataSet->name);
        self::assertCount(0, $dataSet);
    }

    public function testInvalidStructureIndex(): void
    {
        $this->expectException(ResponseParseException::class);
        $this->expectExceptionMessage('structure');

        new V2DataParser()->parse('{"data":{"structures":[],"dataSets":[{"series":{}}]}}');
    }
}
