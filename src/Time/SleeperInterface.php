<?php

declare(strict_types=1);

namespace Istatrestapi\Time;

/**
 * Porta per le attese bloccanti: permette test deterministici senza sleep reali.
 */
interface SleeperInterface
{
    public function sleep(int $microseconds): void;
}
