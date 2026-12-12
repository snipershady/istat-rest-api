<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Query;

use InvalidArgumentException;
use Istatrestapi\Query\DataKey;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DataKey::class)]
final class DataKeyTest extends TestCase
{
    public function testAllKey(): void
    {
        $key = DataKey::all();

        self::assertTrue($key->isAll());
        self::assertSame('all', (string) $key);
    }

    public function testFromDimensionsSupportsWildcardsAndMultipleCodes(): void
    {
        $key = DataKey::fromDimensions(['A', ['IT', 'ITC1'], null, '', '9']);

        self::assertFalse($key->isAll());
        self::assertSame('A.IT+ITC1...9', $key->toString());
        self::assertSame([['A'], ['IT', 'ITC1'], [], [], ['9']], $key->dimensions);
    }

    public function testFromStringRoundTrips(): void
    {
        self::assertSame('A.IT+ITC1..9', DataKey::fromString('A.IT+ITC1..9')->toString());
        self::assertTrue(DataKey::fromString('')->isAll());
        self::assertTrue(DataKey::fromString('all')->isAll());
    }

    public function testMatches(): void
    {
        $key = DataKey::fromString('A.IT+ITC1.');

        self::assertTrue($key->matches(['A', 'ITC1', '9']));
        self::assertFalse($key->matches(['A', 'ITC4', '9']));
        self::assertFalse($key->matches(['M', 'IT', '9']));
        self::assertTrue($key->matches(['A', 'ITC4']), 'lunghezza diversa: nessuna esclusione');
        self::assertTrue(DataKey::all()->matches(['X']));
    }

    public function testRejectsInvalidCodes(): void
    {
        $this->expectException(InvalidArgumentException::class);

        DataKey::fromDimensions(['A', 'I T']);
    }
}
