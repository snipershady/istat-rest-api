<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use InvalidArgumentException;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityMode;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\TimePeriod;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AvailabilityQuery::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(DataKey::class)]
#[UsesClass(TimePeriod::class)]
final class AvailabilityQueryTest extends TestCase
{
    public function testDefaults(): void
    {
        $query = new AvailabilityQuery(new ArtefactReference('IT1', '22_289_DF_DCIS_POPRES1_1'));

        self::assertSame('availableconstraint/IT1,22_289_DF_DCIS_POPRES1_1/all/all/all', $query->path());
        self::assertSame(['mode' => 'available'], $query->parameters());
    }

    public function testFullQuery(): void
    {
        $query = new AvailabilityQuery(
            new ArtefactReference('IT1', 'DF'),
            DataKey::fromString('A.IT'),
            'REF_AREA',
            AvailabilityMode::Exact,
            '2020',
            '2024',
        );

        self::assertSame('availableconstraint/IT1,DF/A.IT/all/REF_AREA', $query->path());
        self::assertSame(['mode' => 'exact', 'startPeriod' => '2020', 'endPeriod' => '2024'], $query->parameters());
    }

    public function testRejectsInvalidComponent(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new AvailabilityQuery(new ArtefactReference('IT1', 'DF'), null, 'REF/AREA');
    }
}
