<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

/**
 * Parametro "detail" delle query sui dati.
 */
enum DataDetail: string
{
    case Full = 'full';
    case DataOnly = 'dataonly';
    case SeriesKeysOnly = 'serieskeysonly';
    case NoData = 'nodata';
}
