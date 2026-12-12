<?php

declare(strict_types=1);

namespace Istatrestapi\Time;

use DateTimeImmutable;
use Override;
use Psr\Clock\ClockInterface;

/**
 * Orologio di sistema PSR-20.
 */
final readonly class SystemClock implements ClockInterface
{
    #[Override]
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
