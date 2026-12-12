<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use Override;

/**
 * Query su un artefatto strutturale: /{type}/{agency}/{id}/{version}.
 */
final readonly class StructureQuery implements QueryInterface
{
    public function __construct(
        public StructureType $type,
        public ArtefactReference $reference,
        public StructureDetail $detail = StructureDetail::Full,
        public References $references = References::None,
    ) {
    }

    #[Override]
    public function path(): string
    {
        return $this->type->value.'/'.$this->reference->toPath();
    }

    #[Override]
    public function parameters(): array
    {
        $parameters = [];
        if (StructureDetail::Full !== $this->detail) {
            $parameters['detail'] = $this->detail->value;
        }

        if (References::None !== $this->references) {
            $parameters['references'] = $this->references->value;
        }

        return $parameters;
    }
}
