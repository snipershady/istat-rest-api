<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Voce di una codelist (es. un comune, un codice ATECO).
 */
final readonly class Code
{
    /**
     * @param array<string, string> $names       nome per lingua
     * @param list<Annotation>      $annotations
     */
    public function __construct(
        public string $id,
        public string $name,
        public array $names = [],
        public ?string $parentId = null,
        public array $annotations = [],
    ) {
    }

    public function nameIn(string $language): string
    {
        return $this->names[$language] ?? $this->name;
    }

    public function annotation(string $type): ?Annotation
    {
        return Annotated::findByType($this->annotations, $type);
    }
}
