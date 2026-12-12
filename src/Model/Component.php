<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

use Istatrestapi\Query\ArtefactReference;

/**
 * Componente di una Data Structure Definition (dimensione o attributo).
 */
final readonly class Component
{
    /**
     * @param int|null    $position         posizione nella chiave di serie (solo dimensioni), a partire da 0
     * @param string|null $assignmentStatus obbligatorietà dell'attributo ("Mandatory"/"Conditional" in v1, "mandatory"/"optional" in v2)
     */
    public function __construct(
        public string $id,
        public ?int $position = null,
        public ?ArtefactReference $codelist = null,
        public ?string $conceptUrn = null,
        public ?string $assignmentStatus = null,
    ) {
    }

    public function withPosition(int $position): self
    {
        return new self($this->id, $position, $this->codelist, $this->conceptUrn, $this->assignmentStatus);
    }
}
