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
     * @param int|null $position posizione nella chiave di serie (solo dimensioni), a partire da 0
     */
    public function __construct(
        public string $id,
        public ?int $position = null,
        public ?ArtefactReference $codelist = null,
        public ?string $conceptUrn = null,
        public ?string $assignmentStatus = null,
    ) {
    }
}
