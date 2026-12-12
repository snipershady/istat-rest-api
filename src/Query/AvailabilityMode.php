<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

/**
 * Parametro "mode" della query availableconstraint.
 */
enum AvailabilityMode: string
{
    case Available = 'available';
    case Exact = 'exact';
}
