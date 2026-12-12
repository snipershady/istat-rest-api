<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;

/**
 * Validazione dei periodi di riferimento SDMX (2024, 2024-03, 2024-03-15, 2024-Q1, 2024-S2, 2024-W05, 2024-M01).
 */
final class TimePeriod
{
    private const string PATTERN = '/^\d{4}(-(\d{2}(-\d{2})?|[QSWMA]\d{1,2}))?$/';

    /**
     * Vero se $period cade nell'intervallo (estremi inclusi). Il confronto è sul prefisso:
     * con fine "2024" è incluso anche "2024-12"; con inizio "2024" è incluso "2024-01".
     */
    public static function within(string $period, ?string $start, ?string $end): bool
    {
        if (null !== $start && strcmp($period, $start) < 0) {
            return false;
        }

        return null === $end || strcmp(substr($period, 0, \strlen($end)), $end) <= 0;
    }

    /**
     * @throws InvalidArgumentException
     */
    public static function assertValid(?string $period): void
    {
        if (null !== $period && 1 !== preg_match(self::PATTERN, $period)) {
            throw new InvalidArgumentException(\sprintf('Periodo non valido: "%s"', $period));
        }
    }
}
