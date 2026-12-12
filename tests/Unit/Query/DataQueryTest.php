<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use InvalidArgumentException;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\DataDetail;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\TimePeriod;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DataQuery::class)]
#[CoversClass(TimePeriod::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(DataKey::class)]
final class DataQueryTest extends TestCase
{
    public function testMinimalQuerySelectsAllSeries(): void
    {
        $query = new DataQuery(new ArtefactReference('IT1', '22_289_DF_DCIS_POPRES1_1'));

        self::assertSame('data/IT1,22_289_DF_DCIS_POPRES1_1/all', $query->path());
        self::assertSame([], $query->parameters());
    }

    public function testAllParametersAreSerialized(): void
    {
        $query = new DataQuery(
            new ArtefactReference('IT1', '22_289_DF_DCIS_POPRES1_1', '1.0'),
            DataKey::fromString('A.IT.JAN.9.TOTAL.'),
            startPeriod: '2020',
            endPeriod: '2024-Q4',
            firstNObservations: 1,
            lastNObservations: 2,
            detail: DataDetail::DataOnly,
            includeHistory: true,
        );

        self::assertSame('data/IT1,22_289_DF_DCIS_POPRES1_1,1.0/A.IT.JAN.9.TOTAL.', $query->path());
        self::assertSame(
            [
                'startPeriod' => '2020',
                'endPeriod' => '2024-Q4',
                'firstNObservations' => '1',
                'lastNObservations' => '2',
                'detail' => 'dataonly',
                'includeHistory' => 'true',
            ],
            $query->parameters(),
        );
    }

    /**
     * @return iterable<string, array{?string, ?int, ?int}>
     */
    public static function invalidProvider(): iterable
    {
        yield 'periodo' => ['20-01', null, null];
        yield 'firstN' => [null, 0, null];
        yield 'lastN' => [null, null, -1];
    }

    #[DataProvider('invalidProvider')]
    public function testInvalidArgumentsAreRejected(?string $start, ?int $firstN, ?int $lastN): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DataQuery(new ArtefactReference('IT1', 'X'), null, $start, null, $firstN, $lastN);
    }

    /**
     * @return iterable<array{string}>
     */
    public static function validPeriodProvider(): iterable
    {
        yield ['2024'];
        yield ['2024-03'];
        yield ['2024-03-15'];
        yield ['2024-Q1'];
        yield ['2024-S2'];
        yield ['2024-W05'];
        yield ['2024-M01'];
    }

    #[DataProvider('validPeriodProvider')]
    public function testValidPeriodsAreAccepted(string $period): void
    {
        $query = new DataQuery(new ArtefactReference('IT1', 'X'), endPeriod: $period);

        self::assertSame(['endPeriod' => $period], $query->parameters());
    }
}
