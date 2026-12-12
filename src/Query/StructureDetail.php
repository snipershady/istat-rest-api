<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

/**
 * Parametro "detail" delle query strutturali.
 */
enum StructureDetail: string
{
    case Full = 'full';
    case AllStubs = 'allstubs';
    case ReferenceStubs = 'referencestubs';
    case AllCompleteStubs = 'allcompletestubs';
    case ReferenceCompleteStubs = 'referencecompletestubs';
    case ReferencePartial = 'referencepartial';
}
