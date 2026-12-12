<?php

declare(strict_types=1);

namespace Istatrestapi\Classification;

use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;

/**
 * Vista specializzata sulla codelist territoriale CL_ITTER107 (Italia, ripartizioni, regioni, province, comuni).
 *
 * Nota: la codelist è storica e contiene anche comuni e province soppressi o ridenominati.
 */
final readonly class Territories
{
    public function __construct(
        public Codelist $codelist,
    ) {
    }

    /**
     * @return list<Code>
     */
    public function ofLevel(TerritoryLevel $level): array
    {
        return $this->codelist->filter(static fn (Code $code): bool => TerritoryLevel::classify($code->id) === $level);
    }

    /**
     * @return list<Code>
     */
    public function municipalities(): array
    {
        return $this->ofLevel(TerritoryLevel::Municipality);
    }

    /**
     * @return list<Code>
     */
    public function provinces(): array
    {
        return $this->ofLevel(TerritoryLevel::Province);
    }

    /**
     * @return list<Code>
     */
    public function regions(): array
    {
        return $this->ofLevel(TerritoryLevel::Region);
    }

    /**
     * Comuni la cui provincia (codice NUTS3, es. "ITC11") è $provinceCode.
     *
     * @return list<Code>
     */
    public function municipalitiesOf(string $provinceCode): array
    {
        return $this->codelist->filter(
            static fn (Code $code): bool => $code->parentId === $provinceCode
                && TerritoryLevel::Municipality === TerritoryLevel::classify($code->id),
        );
    }

    /**
     * Primo antenato di $code al livello indicato (es. la regione di un comune).
     */
    public function ancestorOf(string $code, TerritoryLevel $level): ?Code
    {
        return array_find(
            $this->codelist->ancestorsOf($code),
            static fn (Code $ancestor): bool => TerritoryLevel::classify($ancestor->id) === $level,
        );
    }

    public function find(string $code): ?Code
    {
        return $this->codelist->find($code);
    }

    /**
     * Ricerca per nome tra i soli comuni.
     *
     * @return list<Code>
     */
    public function searchMunicipalities(string $term): array
    {
        return array_values(array_filter(
            $this->codelist->search($term),
            static fn (Code $code): bool => TerritoryLevel::Municipality === TerritoryLevel::classify($code->id),
        ));
    }
}
