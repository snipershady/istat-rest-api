<?php

declare(strict_types=1);

namespace Istatrestapi\Parser;

use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\ComponentValue;
use Istatrestapi\Model\Observation;
use Istatrestapi\Model\Series;

/**
 * Logica comune a SDMX-JSON 1.0 e 2.0 per i messaggi dati con dimensione all'osservazione = TIME_PERIOD.
 *
 * Le chiavi di serie ("0:1:0") e di osservazione ("3") sono indici nei valori dichiarati
 * nella sezione di struttura; vengono risolte in codici ed etichette.
 *
 * @internal usata da V1DataParser e V2DataParser
 */
final readonly class SeriesReader
{
    /**
     * @param JsonNode $structure    sezione di struttura che descrive il dataSet
     * @param string   $datasetKey   chiave delle dimensioni a livello di dataset ("dataset" in 1.0, "dataSet" in 2.0)
     * @param int      $measureCount numero di valori di misura in testa a ogni osservazione
     *
     * @throws ResponseParseException
     *
     * @return list<Series>
     */
    public function read(JsonNode $structure, JsonNode $dataSet, string $datasetKey, int $measureCount = 1): array
    {
        $dimensions = $structure->get('dimensions');
        $datasetDimensions = $this->fixedValues($dimensions->list($datasetKey));
        $seriesDimensions = $this->componentValues($dimensions->list('series'));
        $observationDimension = $this->componentValues($dimensions->list('observation'))[0]
            ?? throw ResponseParseException::unexpected($dimensions->path.'.observation', 'una dimensione di osservazione');
        $attributes = $structure->optional('attributes');
        $seriesAttributes = $this->componentValues($attributes?->list('series') ?? []);
        $observationAttributes = $this->componentValues($attributes?->list('observation') ?? []);

        $series = [];
        foreach ($dataSet->optional('series')?->entries() ?? [] as [$key, $seriesNode]) {
            $resolved = $this->resolveKey($key, $seriesDimensions, $seriesNode->path);
            $series[] = new Series(
                $this->sortByPosition([...$datasetDimensions, ...$resolved]),
                $this->resolveAttributes($seriesNode->list('attributes'), $seriesAttributes),
                $this->observations($seriesNode, $observationDimension, $observationAttributes, $measureCount),
            );
        }

        return $series;
    }

    /**
     * @param array{id: string, position: int, values: list<ComponentValue>}       $timeDimension
     * @param list<array{id: string, position: int, values: list<ComponentValue>}> $attributes
     *
     * @throws ResponseParseException
     *
     * @return list<Observation>
     */
    private function observations(JsonNode $seriesNode, array $timeDimension, array $attributes, int $measureCount): array
    {
        $observations = [];
        foreach ($seriesNode->optional('observations')?->entries() ?? [] as [$index, $observation]) {
            $items = $observation->items();
            $measures = \array_slice($items, 0, $measureCount);
            $value = $measures[0] ?? null;
            $items = \array_slice($items, $measureCount);
            $period = $timeDimension['values'][(int) $index]
                ?? throw ResponseParseException::unexpected($observation->path, 'un indice di periodo valido');
            $observations[] = new Observation(
                $period->id,
                null === $value || $value->isNull() ? null : $value->asString(),
                $this->resolveAttributes($items, $attributes),
            );
        }

        usort($observations, static fn (Observation $a, Observation $b): int => strcmp($a->period, $b->period));

        return $observations;
    }

    /**
     * @param list<array{id: string, position: int, values: list<ComponentValue>}> $dimensions
     *
     * @throws ResponseParseException
     *
     * @return array<int, array{string, ComponentValue}> posizione => [id dimensione, valore]
     */
    private function resolveKey(string $key, array $dimensions, string $path): array
    {
        $indexes = explode(':', $key);
        if (\count($indexes) !== \count($dimensions)) {
            throw ResponseParseException::unexpected($path, \sprintf('una chiave di %d dimensioni', \count($dimensions)));
        }

        $resolved = [];
        foreach ($dimensions as $i => $dimension) {
            $value = $dimension['values'][(int) $indexes[$i]]
                ?? throw ResponseParseException::unexpected($path, 'indici di dimensione validi');
            $resolved[$dimension['position']] = [$dimension['id'], $value];
        }

        return $resolved;
    }

    /**
     * @param list<JsonNode>                                                       $indexes
     * @param list<array{id: string, position: int, values: list<ComponentValue>}> $attributes
     *
     * @throws ResponseParseException
     *
     * @return array<string, ComponentValue>
     */
    private function resolveAttributes(array $indexes, array $attributes): array
    {
        $resolved = [];
        foreach ($indexes as $i => $index) {
            if ($index->isNull() || !isset($attributes[$i])) {
                continue;
            }

            $value = $attributes[$i]['values'][$index->asInt()] ?? null;
            if (null !== $value) {
                $resolved[$attributes[$i]['id']] = $value;
            }
        }

        return $resolved;
    }

    /**
     * Dimensioni a livello di dataset: hanno un solo valore, valido per tutte le serie.
     *
     * @param list<JsonNode> $nodes
     *
     * @throws ResponseParseException
     *
     * @return array<int, array{string, ComponentValue}>
     */
    private function fixedValues(array $nodes): array
    {
        $fixed = [];
        foreach ($this->componentValues($nodes) as $dimension) {
            if (isset($dimension['values'][0])) {
                $fixed[$dimension['position']] = [$dimension['id'], $dimension['values'][0]];
            }
        }

        return $fixed;
    }

    /**
     * @param array<int, array{string, ComponentValue}> $values
     *
     * @return array<string, ComponentValue>
     */
    private function sortByPosition(array $values): array
    {
        ksort($values);
        $sorted = [];
        foreach ($values as [$id, $value]) {
            $sorted[$id] = $value;
        }

        return $sorted;
    }

    /**
     * @param list<JsonNode> $nodes
     *
     * @throws ResponseParseException
     *
     * @return list<array{id: string, position: int, values: list<ComponentValue>}>
     */
    private function componentValues(array $nodes): array
    {
        $components = [];
        foreach ($nodes as $i => $node) {
            $components[] = [
                'id' => $node->string('id'),
                'position' => $node->optional('keyPosition')?->asInt() ?? $i,
                'values' => array_map(
                    static fn (JsonNode $value): ComponentValue => new ComponentValue(
                        $value->string('id'),
                        $value->optionalString('name') ?? $value->string('id'),
                    ),
                    $node->list('values'),
                ),
            ];
        }

        return $components;
    }
}
