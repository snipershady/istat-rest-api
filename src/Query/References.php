<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

/**
 * Parametro "references" delle query strutturali.
 */
enum References: string
{
    case None = 'none';
    case Parents = 'parents';
    case ParentsAndSiblings = 'parentsandsiblings';
    case Children = 'children';
    case Descendants = 'descendants';
    case All = 'all';
}
