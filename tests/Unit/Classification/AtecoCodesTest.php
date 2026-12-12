<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Classification;

use Istatrestapi\Classification\AtecoCodes;
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Model\Annotated;
use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Query\ArtefactReference;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AtecoCodes::class)]
#[CoversClass(AtecoLevel::class)]
#[UsesClass(Annotated::class)]
#[UsesClass(Code::class)]
#[UsesClass(Codelist::class)]
#[UsesClass(ArtefactReference::class)]
final class AtecoCodesTest extends TestCase
{
    private AtecoCodes $ateco;

    #[Override]
    protected function setUp(): void
    {
        $this->ateco = new AtecoCodes(new Codelist(new ArtefactReference('IT1', 'CL_ATECO_2007'), 'ATECO', [], [
            new Code('0010', 'TOTALE'),
            new Code('A', 'agricoltura, silvicoltura e pesca'),
            new Code('01', 'coltivazioni agricole', [], 'A'),
            new Code('011', 'coltivazione di colture agricole non permanenti', [], '01'),
            new Code('0111', 'coltivazione di cereali', [], '011'),
            new Code('01110', 'coltivazione di cereali (escluso il riso)', [], '0111'),
            new Code('011100', 'coltivazione di cereali (escluso il riso)', [], '01110'),
            new Code('S.p.A', 'S.p.A. fittizia', [], 'A'),
        ]));
    }

    /**
     * @return iterable<array{Code, ?AtecoLevel}>
     */
    public static function classificationProvider(): iterable
    {
        yield [new Code('A', 'x'), AtecoLevel::Section];
        yield [new Code('A', 'x', [], 'ROOT'), null];
        yield [new Code('01', 'x', [], 'A'), AtecoLevel::Division];
        yield [new Code('011', 'x', [], '01'), AtecoLevel::Group];
        yield [new Code('0111', 'x', [], '011'), AtecoLevel::ClassLevel];
        yield [new Code('01110', 'x', [], '0111'), AtecoLevel::Category];
        yield [new Code('011100', 'x', [], '01110'), AtecoLevel::Subcategory];
        yield [new Code('0010', 'TOTALE'), null];
        yield [new Code('C-F-45', 'aggregato', [], 'A'), null];
    }

    #[DataProvider('classificationProvider')]
    public function testClassify(Code $code, ?AtecoLevel $expected): void
    {
        self::assertSame($expected, AtecoLevel::classify($code));
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function formatProvider(): iterable
    {
        yield ['01', '01'];
        yield ['011', '01.1'];
        yield ['0111', '01.11'];
        yield ['01110', '01.11.0'];
        yield ['011100', '01.11.00'];
        yield ['A', 'A'];
    }

    #[DataProvider('formatProvider')]
    public function testFormat(string $code, string $expected): void
    {
        self::assertSame($expected, AtecoLevel::format($code));
    }

    public function testNavigation(): void
    {
        self::assertSame(['A'], $this->ids($this->ateco->sections()));
        self::assertSame(['0111'], $this->ids($this->ateco->ofLevel(AtecoLevel::ClassLevel)));
        self::assertSame('coltivazione di cereali', $this->ateco->find('01.11')?->name);
        self::assertSame(['01110'], $this->ids($this->ateco->childrenOf('01.11')));
        self::assertSame('A', $this->ateco->sectionOf('01.11.0')?->id);
        self::assertSame('A', $this->ateco->sectionOf('A')?->id);
        self::assertNull($this->ateco->sectionOf('0010'));
    }

    public function testSearchByCodeOrDescription(): void
    {
        self::assertSame(['0111', '01110', '011100'], $this->ids($this->ateco->search('01.11.')));
        self::assertSame(['01110', '011100'], $this->ids($this->ateco->search('01.11.0')));
        self::assertSame(['S.p.A'], $this->ids($this->ateco->search('S.p.A.')));
        self::assertSame(['0111', '01110', '011100'], $this->ids($this->ateco->search('cereali')));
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
