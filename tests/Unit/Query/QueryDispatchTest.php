<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityQuery;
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

/**
 * Le query delegano al dialetto il metodo corrispondente al proprio tipo (double dispatch).
 */
#[CoversClass(StructureQuery::class)]
#[CoversClass(DataQuery::class)]
#[CoversClass(AvailabilityQuery::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(DataKey::class)]
#[UsesClass(RestRequest::class)]
#[UsesClass(TimePeriod::class)]
final class QueryDispatchTest extends TestCase
{
    public function testEachQueryDispatchesToItsDialectMethod(): void
    {
        $reference = new ArtefactReference('IT1', 'X');
        $dialect = self::createStub(ApiDialectInterface::class);
        $dialect->method('structure')->willReturn(new RestRequest('structure'));
        $dialect->method('data')->willReturn(new RestRequest('data'));
        $dialect->method('availability')->willReturn(new RestRequest('availability'));

        $structure = new StructureQuery(StructureType::Codelist, $reference, StructureDetail::AllStubs, References::Children);
        $data = new DataQuery($reference);
        $availability = new AvailabilityQuery($reference);

        self::assertSame('structure', $structure->toRequest($dialect)->path);
        self::assertSame('data', $data->toRequest($dialect)->path);
        self::assertSame('availability', $availability->toRequest($dialect)->path);
        self::assertSame(ResponseKind::Structure, $structure->responseKind());
        self::assertSame(ResponseKind::Data, $data->responseKind());
        self::assertSame(ResponseKind::Structure, $availability->responseKind());
    }
}
