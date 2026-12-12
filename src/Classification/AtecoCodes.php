<?php

declare(strict_types=1);

namespace Istatrestapi\Classification;

use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;

/**
 * Vista specializzata sulla codelist ATECO 2007 (CL_ATECO_2007).
 */
final readonly class AtecoCodes
{
    public function __construct(
        public Codelist $codelist,
    ) {
    }

    /**
     * @return list<Code>
     */
    public function ofLevel(AtecoLevel $level): array
    {
        return $this->codelist->filter(static fn (Code $code): bool => AtecoLevel::classify($code) === $level);
    }

    /**
     * @return list<Code>
     */
    public function sections(): array
    {
        return $this->ofLevel(AtecoLevel::Section);
    }

    /**
     * Cerca un codice accettando anche la notazione puntata ("01.11" o "0111").
     */
    public function find(string $code): ?Code
    {
        return $this->codelist->find(str_replace('.', '', trim($code)));
    }

    /**
     * @return list<Code>
     */
    public function childrenOf(string $code): array
    {
        return $this->codelist->childrenOf(str_replace('.', '', trim($code)));
    }

    /**
     * Sezione (lettera) a cui appartiene il codice.
     */
    public function sectionOf(string $code): ?Code
    {
        $normalized = str_replace('.', '', trim($code));

        return array_find(
            [$this->codelist->find($normalized), ...$this->codelist->ancestorsOf($normalized)],
            static fn (?Code $candidate): bool => $candidate instanceof Code && AtecoLevel::Section === AtecoLevel::classify($candidate),
        );
    }

    /**
     * Ricerca per descrizione o per prefisso di codice (anche in notazione puntata).
     *
     * @return list<Code>
     */
    public function search(string $term): array
    {
        $isCode = 1 === preg_match('/^[\d.]+$/', trim($term));

        return $this->codelist->search($isCode ? str_replace('.', '', $term) : $term);
    }
}
