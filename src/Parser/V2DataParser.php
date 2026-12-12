<?php

declare(strict_types=1);

namespace Istatrestapi\Parser;

use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\DataSet;
use Override;

/**
 * Messaggio dati SDMX-JSON 2.0 (API v2).
 *
 * Differenze rispetto alla 1.0: le strutture sono in "data.structures" e ogni dataSet indica
 * la propria con l'indice "structure"; le dimensioni di dataset sono sotto "dataSet"; i valori
 * possono essere numerici; con più misure ("measures.observation") i rispettivi valori precedono
 * gli indici degli attributi in ogni osservazione (viene esposta la prima misura).
 */
final readonly class V2DataParser implements DataParserInterface
{
    public function __construct(
        private SeriesReader $reader = new SeriesReader(),
    ) {
    }

    #[Override]
    public function parse(string $json): DataSet
    {
        $data = JsonNode::decode($json)->get('data');
        $structures = $data->list('structures');

        $series = [];
        foreach ($data->list('dataSets') as $dataSet) {
            $index = $dataSet->optional('structure')?->asInt() ?? 0;
            $structure = $structures[$index]
                ?? throw ResponseParseException::unexpected($dataSet->path.'.structure', 'un indice di struttura valido');
            $measureCount = max(1, \count($structure->optional('measures')?->list('observation') ?? []));
            $series = [...$series, ...$this->reader->read($structure, $dataSet, 'dataSet', $measureCount)];
        }

        return new DataSet(($structures[0] ?? null)?->optionalString('name') ?? '', $series);
    }
}
