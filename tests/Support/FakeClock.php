<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Support;

use DateTimeImmutable;
use Istatrestapi\Time\SleeperInterface;
use Override;
use Psr\Clock\ClockInterface;

/**
 * Orologio controllabile che funge anche da sleeper: dormire fa avanzare il tempo.
 */
final class FakeClock implements ClockInterface, SleeperInterface
{
    /** @var list<int> */
    public array $sleeps = [];

    public function __construct(
        private DateTimeImmutable $now = new DateTimeImmutable('2026-01-01T00:00:00.000000Z'),
    ) {
    }

    #[Override]
    public function now(): DateTimeImmutable
    {
        return $this->now;
    }

    #[Override]
    public function sleep(int $microseconds): void
    {
        $this->sleeps[] = $microseconds;
        $this->advance($microseconds);
    }

    public function advance(int $microseconds): void
    {
        $this->now = $this->now->modify(\sprintf('+%d microseconds', $microseconds));
    }
}
