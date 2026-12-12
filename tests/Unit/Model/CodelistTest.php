<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Model;

use Istatrestapi\Model\Annotated;
use Istatrestapi\Model\Annotation;
use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Query\ArtefactReference;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Codelist::class)]
#[CoversClass(Code::class)]
#[CoversClass(Annotated::class)]
#[UsesClass(Annotation::class)]
#[UsesClass(ArtefactReference::class)]
final class CodelistTest extends TestCase
{
    private Codelist $codelist;

    #[Override]
    protected function setUp(): void
    {
        $this->codelist = new Codelist(new ArtefactReference('IT1', 'CL_TEST'), 'Test', ['it' => 'Test'], [
            new Code('IT', 'Italia', ['it' => 'Italia', 'en' => 'Italy']),
            new Code('ITC', 'Nord-ovest', [], 'IT'),
            new Code('ITC1', 'Piemonte', [], 'ITC', [new Annotation('ORDER', 'ORDER', 'ORDER', '3')]),
            new Code('001272', 'Torino', [], 'ITC1'),
            new Code('LOOP', 'Ciclo', [], 'LOOP'),
            new Code('ORPHAN', 'Orfano', [], 'MISSING'),
        ]);
    }

    public function testFindAndCount(): void
    {
        self::assertCount(6, $this->codelist);
        self::assertSame('Piemonte', $this->codelist->find('ITC1')?->name);
        self::assertNull($this->codelist->find('XX'));
    }

    public function testHierarchyNavigation(): void
    {
        self::assertSame(['ITC'], $this->ids($this->codelist->childrenOf('IT')));
        self::assertSame(['IT'], $this->ids($this->codelist->roots()));
        self::assertSame(['ITC1', 'ITC', 'IT'], $this->ids($this->codelist->ancestorsOf('001272')));
        self::assertSame([], $this->ids($this->codelist->ancestorsOf('LOOP')));
        self::assertSame([], $this->ids($this->codelist->ancestorsOf('ORPHAN')));
        self::assertSame([], $this->ids($this->codelist->ancestorsOf('XX')));
    }

    public function testSearchMatchesNamesInAnyLanguageAndCodePrefix(): void
    {
        self::assertSame(['IT'], $this->ids($this->codelist->search('ITALY')));
        self::assertSame(['001272'], $this->ids($this->codelist->search(' tor')));
        self::assertSame(['001272'], $this->ids($this->codelist->search('0012')));
        self::assertSame([], $this->codelist->search('  '));
    }

    public function testCodeHelpers(): void
    {
        $italy = $this->codelist->find('IT');
        $piemonte = $this->codelist->find('ITC1');

        self::assertNotNull($italy);
        self::assertNotNull($piemonte);
        self::assertSame('Italy', $italy->nameIn('en'));
        self::assertSame('Italia', $italy->nameIn('de'));
        self::assertSame('3', $piemonte->annotation('ORDER')?->text);
        self::assertNull($piemonte->annotation('OTHER'));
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
