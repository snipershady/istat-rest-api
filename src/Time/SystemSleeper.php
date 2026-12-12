<?php

declare(strict_types=1);

namespace Istatrestapi\Time;

use Override;

/**
 * Sleeper reale basato su usleep().
 */
final readonly class SystemSleeper implements SleeperInterface
{
    #[Override]
    public function sleep(int $microseconds): void
    {
        if ($microseconds > 0) {
            usleep($microseconds);
        }
    }
}
