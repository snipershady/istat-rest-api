<?php

declare(strict_types=1);

namespace Istatrestapi\Parser;

use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\DataSet;
use Override;

/**
 * Messaggio dati SDMX-JSON 1.0 (API v1): un'unica sezione "data.structure" per tutti i dataSets.
 */
final readonly class V1DataParser implements DataParserInterface
{
    public function __construct(
        private SeriesReader $reader = new SeriesReader(),
    ) {
    }

    #[Override]
    public function parse(string $json): DataSet
    {
        $data = JsonNode::decode($json)->get('data');
        $structure = $data->get('structure');

        $series = [];
        foreach ($data->list('dataSets') as $dataSet) {
            $series = [...$series, ...$this->reader->read($structure, $dataSet, 'dataset')];
        }

        return new DataSet($structure->optionalString('name') ?? '', $series);
    }
}
