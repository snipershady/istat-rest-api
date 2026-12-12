<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Annotazione SDMX associata a un artefatto o a un codice.
 */
final readonly class Annotation
{
    public function __construct(
        public ?string $id,
        public ?string $type,
        public ?string $title,
        public ?string $text,
    ) {
    }
}
