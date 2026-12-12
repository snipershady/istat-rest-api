<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Parser;

use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\Annotated;
use Istatrestapi\Model\Annotation;
use Istatrestapi\Model\AvailableValues;
use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Model\Component;
use Istatrestapi\Model\Dataflow;
use Istatrestapi\Model\DataStructure;
use Istatrestapi\Parser\StructureParser;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Tests\Support\Fixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(StructureParser::class)]
#[UsesClass(JsonNode::class)]
#[UsesClass(ResponseParseException::class)]
#[UsesClass(Annotated::class)]
#[UsesClass(Annotation::class)]
#[UsesClass(AvailableValues::class)]
#[UsesClass(Code::class)]
#[UsesClass(Codelist::class)]
#[UsesClass(Component::class)]
#[UsesClass(Dataflow::class)]
#[UsesClass(DataStructure::class)]
#[UsesClass(ArtefactReference::class)]
final class StructureParserTest extends TestCase
{
    public function testParsesRealDataflows(): void
    {
        $dataflows = new StructureParser()->parseDataflows(Fixture::load('dataflows'));

        self::assertCount(3, $dataflows);
        $population = $dataflows[2];
        self::assertSame('22_289_DF_DCIS_POPRES1_1', $population->id());
        self::assertSame('IT1', $population->reference->agencyId);
        self::assertSame('1.0', $population->reference->version);
        self::assertSame('Italia, regioni, province', $population->name);
        self::assertSame('DCIS_POPRES1', $population->structure?->id);
        self::assertNotNull($population->annotation('LAST_UPDATE'));
    }

    public function testParsesRealCodelist(): void
    {
        $codelists = new StructureParser()->parseCodelists(Fixture::load('codelist_itter107'));

        self::assertCount(1, $codelists);
        $territory = $codelists[0];
        self::assertSame('CL_ITTER107', $territory->reference->id);
        self::assertSame('Territorio', $territory->name);
        self::assertSame(['it' => 'Territorio'], $territory->names);
        $turin = $territory->find('001272');
        self::assertNotNull($turin);
        self::assertSame('ITC11', $turin->parentId);
        self::assertSame('Torino', $turin->name);
    }

    public function testParsesCodeAnnotations(): void
    {
        $ateco = new StructureParser()->parseCodelists(Fixture::load('codelist_ateco2007'))[0];

        self::assertSame('ORDER', $ateco->find('A')?->annotation('ORDER')?->id);
    }

    public function testParsesRealDataStructure(): void
    {
        $structure = new StructureParser()->parseDataStructures(Fixture::load('datastructure_popres1'))[0];

        self::assertSame('DCIS_POPRES1', $structure->reference->id);
        self::assertSame(['FREQ', 'REF_AREA', 'DATA_TYPE', 'SEX', 'AGE', 'MARITAL_STATUS'], $structure->dimensionIds());
        $area = $structure->dimension('REF_AREA');
        self::assertNotNull($area);
        self::assertSame('CL_ITTER107', $area->codelist?->id);
        self::assertSame(1, $area->position);
        self::assertNotNull($structure->timeDimension);
        self::assertSame('TIME_PERIOD', $structure->timeDimension->id);
        self::assertNull($structure->timeDimension->codelist);
        self::assertSame('OBS_VALUE', $structure->primaryMeasureId);
        self::assertNotSame([], $structure->attributes);
        self::assertSame('Conditional', $structure->attributes[0]->assignmentStatus);
    }

    public function testDataStructureWithoutOptionalLists(): void
    {
        $json = '{"data":{"dataStructures":[{"id":"D","agencyID":"IT1","name":"D","dataStructureComponents":{"dimensionList":{"dimensions":[{"id":"B","position":2},{"id":"A","position":1}]}}}]}}';

        $structure = new StructureParser()->parseDataStructures($json)[0];

        self::assertSame(['A', 'B'], $structure->dimensionIds());
        self::assertSame('1.0', $structure->reference->version);
        self::assertNull($structure->timeDimension);
        self::assertNull($structure->primaryMeasureId);
        self::assertSame([], $structure->attributes);
    }

    public function testParsesRealAvailability(): void
    {
        $values = new StructureParser()->parseAvailableValues(Fixture::load('availability_popres1'));

        self::assertSame(['A'], $values->for('FREQ'));
        self::assertSame(['1', '2', '9'], $values->for('SEX'));
        self::assertContains('ITC11', $values->for('REF_AREA'));
        self::assertSame([], $values->for('TIME_PERIOD'));
        self::assertSame(['FREQ', 'REF_AREA', 'DATA_TYPE', 'SEX', 'AGE', 'MARITAL_STATUS', 'TIME_PERIOD'], $values->componentIds());
    }

    public function testAvailabilityMergesIncludedRegionsAndSkipsExcluded(): void
    {
        $json = '{"data":{"contentConstraints":[{"cubeRegions":['
            .'{"isIncluded":true,"keyValues":[{"id":"SEX","values":["1"]}]},'
            .'{"keyValues":[{"id":"SEX","values":["1","2"]}]},'
            .'{"isIncluded":false,"keyValues":[{"id":"SEX","values":["9"]}]}'
            .']}]}}';

        self::assertSame(['1', '2'], new StructureParser()->parseAvailableValues($json)->for('SEX'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidReferenceProvider(): iterable
    {
        yield 'agency non valida' => ['{"data":{"codelists":[{"id":"X","agencyID":"I T","name":"x"}]}}'];
        yield 'urn struttura non valido' => ['{"data":{"dataflows":[{"id":"X","agencyID":"IT1","name":"x","structure":"bad"}]}}'];
    }

    #[DataProvider('invalidReferenceProvider')]
    public function testInvalidReferencesAreReportedAsParseErrors(string $json): void
    {
        $parser = new StructureParser();

        $this->expectException(ResponseParseException::class);

        $parser->parseDataflows($json);
        $parser->parseCodelists($json);
    }

    public function testParsesSdmxJson2Structures(): void
    {
        $parser = new StructureParser();

        $codelist = $parser->parseCodelists(Fixture::load('v2_codelist_ateco2007'))[0];
        self::assertSame('Ateco 2007', $codelist->names['it']);
        self::assertSame('01', $codelist->find('011')?->parentId);

        $dataflow = $parser->parseDataflows(Fixture::load('v2_dataflow_popres1'))[0];
        self::assertSame('DCIS_POPRES1', $dataflow->structure?->id);

        $structure = $parser->parseDataStructures(Fixture::load('v2_datastructure_popres1'))[0];
        // SDMX-JSON 2.0 numera le posizioni da 1: vengono normalizzate a base 0.
        self::assertSame([0, 1, 2, 3, 4, 5], array_map(static fn (Component $dimension): ?int => $dimension->position, $structure->dimensions));
        self::assertNotNull($structure->timeDimension);
        self::assertSame('TIME_PERIOD', $structure->timeDimension->id);
        self::assertSame(6, $structure->timeDimension->position);
        self::assertSame('OBS_VALUE', $structure->primaryMeasureId);
        self::assertSame('optional', $structure->attributes[0]->assignmentStatus);

        self::assertSame([], $parser->parseAvailableValues(Fixture::load('v2_availability_empty'))->componentIds());
    }

    public function testParsesSdmxJson2DataConstraints(): void
    {
        $json = '{"data":{"dataConstraints":[{"cubeRegions":[{"keyValues":[{"id":"FREQ","values":["A","M"]}]}]}]}}';

        self::assertSame(['A', 'M'], new StructureParser()->parseAvailableValues($json)->for('FREQ'));
    }

    public function testMissingDataSectionIsAParseError(): void
    {
        $this->expectException(ResponseParseException::class);

        new StructureParser()->parseCodelists('{"meta":{}}');
    }
}
