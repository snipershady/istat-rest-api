<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Classification;

use Istatrestapi\Classification\Territories;
use Istatrestapi\Classification\TerritoryLevel;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\Annotated;
use Istatrestapi\Model\Annotation;
use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Parser\StructureParser;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Tests\Support\Fixture;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Territories::class)]
#[CoversClass(TerritoryLevel::class)]
#[UsesClass(StructureParser::class)]
#[UsesClass(JsonNode::class)]
#[UsesClass(Annotated::class)]
#[UsesClass(Annotation::class)]
#[UsesClass(Code::class)]
#[UsesClass(Codelist::class)]
#[UsesClass(ArtefactReference::class)]
final class TerritoriesTest extends TestCase
{
    private Territories $territories;

    #[Override]
    protected function setUp(): void
    {
        $this->territories = new Territories(new StructureParser()->parseCodelists(Fixture::load('codelist_itter107'))[0]);
    }

    /**
     * @return iterable<array{string, ?TerritoryLevel}>
     */
    public static function classificationProvider(): iterable
    {
        yield ['IT', TerritoryLevel::Country];
        yield ['ITC', TerritoryLevel::Area];
        yield ['ITC1', TerritoryLevel::Region];
        yield ['ITDA', TerritoryLevel::Region];
        yield ['ITC11', TerritoryLevel::Province];
        yield ['ITC4A', TerritoryLevel::Province];
        yield ['IT108', TerritoryLevel::Province];
        yield ['IT119', TerritoryLevel::Province];
        yield ['001272', TerritoryLevel::Municipality];
        yield ['ITCD', null];
        yield ['00', null];
        yield ['INH_UN1000', null];
    }

    #[DataProvider('classificationProvider')]
    public function testClassify(string $code, ?TerritoryLevel $expected): void
    {
        self::assertSame($expected, TerritoryLevel::classify($code));
    }

    public function testLevels(): void
    {
        self::assertSame(['001001', '015146', '108033', '001272', '022205'], $this->ids($this->territories->municipalities()));
        self::assertSame(['ITC11', 'ITD10', 'IT108'], $this->ids($this->territories->provinces()));
        self::assertSame(['ITC1', 'ITC4', 'ITDA'], $this->ids($this->territories->regions()));
        self::assertSame(['IT'], $this->ids($this->territories->ofLevel(TerritoryLevel::Country)));
    }

    public function testNavigation(): void
    {
        self::assertSame(['001001', '001272'], $this->ids($this->territories->municipalitiesOf('ITC11')));
        self::assertSame('Piemonte', $this->territories->ancestorOf('001272', TerritoryLevel::Region)?->name);
        // Province IT1nn: Monza -> Monza e della Brianza (IT108) -> Lombardia (ITC4)
        self::assertSame('Monza e della Brianza', $this->territories->ancestorOf('108033', TerritoryLevel::Province)?->name);
        self::assertSame('Lombardia', $this->territories->ancestorOf('108033', TerritoryLevel::Region)?->name);
        self::assertSame(['108033'], $this->ids($this->territories->municipalitiesOf('IT108')));
        self::assertNull($this->territories->ancestorOf('001272', TerritoryLevel::Municipality));
        self::assertSame('Agliè', $this->territories->find('001001')?->name);
        self::assertSame(['001272'], $this->ids($this->territories->searchMunicipalities('torino')));
    }

    /**
     * @param list<Code> $codes
     *
     * @return list<string>
     */
    private function ids(array $codes): array
    {
        return array_map(static fn (Code $code): string => $code->id, $codes);
    }
}
