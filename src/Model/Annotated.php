<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Ricerca di annotazioni per tipo, condivisa dagli oggetti annotati.
 */
final class Annotated
{
    /**
     * @param list<Annotation> $annotations
     */
    public static function findByType(array $annotations, string $type): ?Annotation
    {
        return array_find($annotations, static fn (Annotation $annotation): bool => $annotation->type === $type);
    }
}
