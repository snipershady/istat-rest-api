<?php

declare(strict_types=1);

namespace Istatrestapi\Parser;

use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Model\DataSet;

/**
 * Converte un messaggio dati SDMX-JSON in DataSet.
 */
interface DataParserInterface
{
    /**
     * @throws ResponseParseException
     */
    public function parse(string $json): DataSet;
}
