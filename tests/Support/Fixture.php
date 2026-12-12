<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Support;

use RuntimeException;

/**
 * Accesso alle risposte reali ISTAT (ridotte) in tests/Fixtures.
 */
final class Fixture
{
    private function __construct()
    {
    }

    public static function load(string $name): string
    {
        $contents = file_get_contents(__DIR__.'/../Fixtures/'.$name.'.json');
        if (false === $contents) {
            throw new RuntimeException('Fixture mancante: '.$name);
        }

        return $contents;
    }
}
