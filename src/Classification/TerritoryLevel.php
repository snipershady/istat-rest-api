<?php

declare(strict_types=1);

namespace Istatrestapi\Classification;

/**
 * Livello territoriale di un codice della codelist CL_ITTER107.
 *
 * La classificazione si basa sulla forma del codice: NUTS per ripartizioni, regioni e province,
 * codice ISTAT a 6 cifre per i comuni. Le province istituite dopo la codifica NUTS (Monza e della
 * Brianza, Fermo, Barletta-Andria-Trani, Sud Sardegna, Gallura Nord-Est Sardegna, Sulcis Iglesiente)
 * hanno codici "IT1nn" (es. "IT108").
 *
 * Trentino-Alto Adige: il livello Region (NUTS2) dei suoi comuni è la provincia autonoma
 * ("ITD1" Bolzano, "ITD2" Trento); la regione amministrativa è "ITDA". I codici di aggregati speciali (es. "ITCD" Nord,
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
            1 === preg_match('/^(IT[C-I]\d[0-9A-Z]|IT1\d{2})$/', $code) => self::Province,
            1 === preg_match('/^\d{6}$/', $code) => self::Municipality,
            default => null,
        };
    }
}
