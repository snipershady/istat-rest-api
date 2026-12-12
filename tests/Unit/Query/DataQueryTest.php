<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use InvalidArgumentException;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\TimePeriod;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DataQuery::class)]
#[CoversClass(AvailabilityQuery::class)]
#[CoversClass(TimePeriod::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(DataKey::class)]
final class DataQueryTest extends TestCase
{
    public function testDefaultsSelectAllSeries(): void
    {
        $data = new DataQuery(new ArtefactReference('IT1', 'X'));
        $availability = new AvailabilityQuery(new ArtefactReference('IT1', 'X'));

        self::assertTrue($data->key->isAll());
        self::assertTrue($availability->key->isAll());
        self::assertSame('all', $availability->componentId);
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
    public function testInvalidDataQueryArguments(?string $start, ?int $firstN, ?int $lastN): void
    {
        $this->expectException(InvalidArgumentException::class);

        new DataQuery(new ArtefactReference('IT1', 'X'), null, $start, null, $firstN, $lastN);
    }

    public function testInvalidAvailabilityComponent(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new AvailabilityQuery(new ArtefactReference('IT1', 'DF'), null, 'REF/AREA');
    }

    public function testInvalidAvailabilityPeriod(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new AvailabilityQuery(new ArtefactReference('IT1', 'DF'), null, 'all', endPeriod: '2024/01');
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
        self::assertSame($period, new DataQuery(new ArtefactReference('IT1', 'X'), endPeriod: $period)->endPeriod);
    }
}
