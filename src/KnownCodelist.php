<?php

declare(strict_types=1);

namespace Istatrestapi;

/**
 * Codelist ISTAT di uso frequente (agenzia IT1).
 */
enum KnownCodelist: string
{
    /**
     * Territorio: Italia, ripartizioni, regioni, province, comuni (inclusi i soppressi).
     */
    case Territory = 'CL_ITTER107';

    /**
     * Classificazione delle attività economiche ATECO 2007.
     */
    case Ateco2007 = 'CL_ATECO_2007';
}
