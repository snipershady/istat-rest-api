<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Model;

use Istatrestapi\Model\AvailableValues;
use Istatrestapi\Model\ComponentValue;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Model\Observation;
use Istatrestapi\Model\Series;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DataSet::class)]
#[CoversClass(Series::class)]
#[CoversClass(Observation::class)]
#[CoversClass(AvailableValues::class)]
#[CoversClass(ComponentValue::class)]
final class DataSetTest extends TestCase
{
    public function testFilterAndSeriesHelpers(): void
    {
        $male = new Series(
            ['FREQ' => new ComponentValue('A', 'annuale'), 'SEX' => new ComponentValue('1', 'maschi')],
            [],
            [new Observation('2024', '10'), new Observation('2025', 'n.d.'), new Observation('2026', null)],
        );
        $female = new Series(['FREQ' => new ComponentValue('A', 'annuale'), 'SEX' => new ComponentValue('2', 'femmine')], [], []);
        $dataSet = new DataSet('Popolazione', [$male, $female]);

        self::assertCount(2, $dataSet);
        self::assertSame('maschi', $male->dimension('SEX')?->name);
        self::assertSame([$female], $dataSet->filter(['SEX' => '2']));
        self::assertSame([$male, $female], $dataSet->filter(['FREQ' => 'A']));
        self::assertSame([], $dataSet->filter(['MISSING' => 'x']));
        self::assertSame('A.1', $male->key());
        self::assertNull($male->dimension('X'));
        self::assertNull($male->observation('1999'));
        self::assertSame(['2024' => 10.0, '2025' => null, '2026' => null], $male->toArray());
    }

    public function testAvailableValues(): void
    {
        $values = new AvailableValues(['SEX' => ['1', '2']]);

        self::assertSame(['1', '2'], $values->for('SEX'));
        self::assertSame([], $values->for('AGE'));
        self::assertSame(['SEX'], $values->componentIds());
    }
}
