<?php

declare(strict_types=1);

namespace Istatrestapi\Classification;

use Istatrestapi\Model\Code;

/**
 * Livello gerarchico di un codice ATECO 2007 nella codelist CL_ATECO_2007.
 *
 * I codici ISTAT non hanno punti: "01" divisione, "011" gruppo, "0111" classe, "01110" categoria,
 * "011100" sottocategoria. I codici numerici senza genitore (es. "0010" TOTALE) sono aggregati
 * statistici e non appartengono alla classificazione.
 */
enum AtecoLevel: string
{
    case Section = 'section';
    case Division = 'division';
    case Group = 'group';
    case ClassLevel = 'class';
    case Category = 'category';
    case Subcategory = 'subcategory';

    public static function classify(Code $code): ?self
    {
        if (1 === preg_match('/^[A-U]$/', $code->id)) {
            return null === $code->parentId ? self::Section : null;
        }

        if (null === $code->parentId || 1 !== preg_match('/^\d{2,6}$/', $code->id)) {
            return null;
        }

        return match (\strlen($code->id)) {
            2 => self::Division,
            3 => self::Group,
            4 => self::ClassLevel,
            5 => self::Category,
            default => self::Subcategory,
        };
    }

    /**
     * Codice nella notazione puntata ufficiale (es. "01110" => "01.11.0").
     */
    public static function format(string $code): string
    {
        if (1 !== preg_match('/^\d{3,6}$/', $code)) {
            return $code;
        }

        $formatted = substr($code, 0, 2).'.'.substr($code, 2, 2);

        return \strlen($code) > 4 ? $formatted.'.'.substr($code, 4) : $formatted;
    }
}
