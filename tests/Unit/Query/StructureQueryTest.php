<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\References;
use Istatrestapi\Query\StructureDetail;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(StructureQuery::class)]
#[UsesClass(ArtefactReference::class)]
final class StructureQueryTest extends TestCase
{
    public function testDefaultQueryHasNoParameters(): void
    {
        $query = new StructureQuery(StructureType::Codelist, new ArtefactReference('IT1', 'CL_ATECO_2007'));

        self::assertSame('codelist/IT1/CL_ATECO_2007/latest', $query->path());
        self::assertSame([], $query->parameters());
    }

    public function testDetailAndReferencesAreSent(): void
    {
        $query = new StructureQuery(
            StructureType::Dataflow,
            new ArtefactReference('IT1', '22_289', '1.0'),
            StructureDetail::ReferenceStubs,
            References::Children,
        );

        self::assertSame('dataflow/IT1/22_289/1.0', $query->path());
        self::assertSame(['detail' => 'referencestubs', 'references' => 'children'], $query->parameters());
    }
}
