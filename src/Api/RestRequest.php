<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

/**
 * Richiesta REST già tradotta nella sintassi di una versione dell'API.
 */
final readonly class RestRequest
{
    /**
     * @param string                $path       relativo all'endpoint REST, senza slash iniziale
     * @param array<string, string> $parameters query string
     */
    public function __construct(
        public string $path,
        public array $parameters = [],
    ) {
    }
}
