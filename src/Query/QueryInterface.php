<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

/**
 * Una query REST SDMX: path relativo all'endpoint e parametri di query string.
 */
interface QueryInterface
{
    /**
     * Path relativo (senza slash iniziale), con segmenti già codificati.
     */
    public function path(): string;

    /**
     * @return array<string, string>
     */
    public function parameters(): array;
}
