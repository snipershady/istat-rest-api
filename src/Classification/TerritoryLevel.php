<?php

declare(strict_types=1);

namespace Istatrestapi\Classification;

/**
 * Livello territoriale di un codice della codelist CL_ITTER107.
 *
 * La classificazione si basa sulla forma del codice: NUTS per ripartizioni, regioni e province,
 * codice ISTAT a 6 cifre per i comuni. I codici di aggregati speciali (es. "ITCD" Nord,
 * fasce di popolazione) non corrispondono ad alcun livello.
 */
enum TerritoryLevel: string
{
    case Country = 'country';
    case Area = 'area';
    case Region = 'region';
    case Province = 'province';
    case Municipality = 'municipality';

    public static function classify(string $code): ?self
    {
        return match (true) {
            'IT' === $code => self::Country,
            1 === preg_match('/^IT[C-I]$/', $code) => self::Area,
            1 === preg_match('/^IT[C-I][0-9A]$/', $code) => self::Region,
            1 === preg_match('/^IT[C-I]\d[0-9A-Z]$/', $code) => self::Province,
            1 === preg_match('/^\d{6}$/', $code) => self::Municipality,
            default => null,
        };
    }
}
