<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

use Countable;
use Override;

/**
 * Risultato di una query sui dati.
 */
final readonly class DataSet implements Countable
{
    /**
     * @param list<Series> $series
     */
    public function __construct(
        public string $name,
        public array $series,
    ) {
    }

    #[Override]
    public function count(): int
    {
        return \count($this->series);
    }

    /**
     * Serie i cui valori di dimensione corrispondono a tutti i filtri.
     *
     * @param array<string, string> $filters per id di dimensione
     *
     * @return list<Series>
     */
    public function filter(array $filters): array
    {
        return array_values(array_filter(
            $this->series,
            static fn (Series $series): bool => array_all($filters, static fn (string $code, $dimension): bool => $series->dimension($dimension)?->id === $code),
        ));
    }
}
