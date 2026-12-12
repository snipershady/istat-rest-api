<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;
use Override;

/**
 * Query su un artefatto strutturale (dataflow, codelist, datastructure...).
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
    public function toRequest(ApiDialectInterface $dialect): RestRequest
    {
        return $dialect->structure($this);
    }

    #[Override]
    public function responseKind(): ResponseKind
    {
        return ResponseKind::Structure;
    }
}
