<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

/**
 * Tipi di artefatti strutturali interrogabili (SDMX REST 2.1).
 */
enum StructureType: string
{
    case Dataflow = 'dataflow';
    case DataStructure = 'datastructure';
    case Codelist = 'codelist';
    case ConceptScheme = 'conceptscheme';
    case CategoryScheme = 'categoryscheme';
    /**
     * Collegamenti tra artefatti (es. dataflow) e categorie di un category scheme.
     */
    case Categorisation = 'categorisation';
    case ContentConstraint = 'contentconstraint';
}
