<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Time;

use DateTimeImmutable;
use Istatrestapi\Time\SystemClock;
use Istatrestapi\Time\SystemSleeper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SystemClock::class)]
#[CoversClass(SystemSleeper::class)]
final class SystemTimeTest extends TestCase
{
    public function testClockReturnsCurrentTime(): void
    {
        $before = new DateTimeImmutable();
        $now = new SystemClock()->now();

        self::assertGreaterThanOrEqual($before, $now);
    }

    public function testSleeperWaitsAtLeastTheRequestedTime(): void
    {
        $sleeper = new SystemSleeper();
        $start = hrtime(true);
        $sleeper->sleep(1_000);
        $sleeper->sleep(0);
        $sleeper->sleep(-5);

        self::assertGreaterThanOrEqual(1_000_000, hrtime(true) - $start);
    }
}
