<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

/**
 * Versione dell'API SDMX REST da usare.
 *
 * - V1: SDMX REST 1.x (SDMX 2.1), path "/data/{flowRef}/{key}", formato SDMX-JSON 1.0.
 * - V2: SDMX REST 2.x (SDMX 3.0), path "/v2/data/dataflow/{agency}/{id}/{version}/{key}", formato SDMX-JSON 2.0.
 */
enum ApiVersion: string
{
    case V1 = 'v1';
    case V2 = 'v2';

    public function dialect(): ApiDialectInterface
    {
        return match ($this) {
            self::V1 => new V1Dialect(),
            self::V2 => new V2Dialect(),
        };
    }
}
