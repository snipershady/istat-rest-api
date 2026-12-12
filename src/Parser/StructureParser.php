<?php

declare(strict_types=1);

namespace Istatrestapi\Parser;

use InvalidArgumentException;
use Istatrestapi\Exception\ResponseParseException;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\Annotation;
use Istatrestapi\Model\AvailableValues;
use Istatrestapi\Model\Code;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Model\Component;
use Istatrestapi\Model\Dataflow;
use Istatrestapi\Model\DataStructure;
use Istatrestapi\Query\ArtefactReference;

/**
 * Converte i messaggi SDMX-JSON di struttura nei modelli della libreria.
 *
 * Supporta sia SDMX-JSON 1.0 (API v1) sia 2.0 (API v2), che differiscono solo in pochi punti:
 * timeDimensions (lista) / timeDimension (oggetto), primaryMeasure / measures, assignmentStatus / usage,
 * contentConstraints / dataConstraints, posizioni delle dimensioni da 0 / da 1.
 */
final readonly class StructureParser
{
    /**
     * @throws ResponseParseException
     *
     * @return list<Dataflow>
     */
    public function parseDataflows(string $json): array
    {
        return array_map(
            fn (JsonNode $node): Dataflow => new Dataflow(
                $this->reference($node),
                $node->string('name'),
                $node->localized('names'),
                null === ($structure = $node->optionalString('structure')) ? null : $this->urn($structure, $node->path),
                $this->annotations($node),
            ),
            $this->artefacts($json, 'dataflows'),
        );
    }

    /**
     * @throws ResponseParseException
     *
     * @return list<Codelist>
     */
    public function parseCodelists(string $json): array
    {
        return array_map(
            fn (JsonNode $node): Codelist => new Codelist(
                $this->reference($node),
                $node->string('name'),
                $node->localized('names'),
                array_map(
                    fn (JsonNode $code): Code => new Code(
                        $code->string('id'),
                        $code->string('name'),
                        $code->localized('names'),
                        $code->optionalString('parent'),
                        $this->annotations($code),
                    ),
                    $node->list('codes'),
                ),
            ),
            $this->artefacts($json, 'codelists'),
        );
    }

    /**
     * @throws ResponseParseException
     *
     * @return list<DataStructure>
     */
    public function parseDataStructures(string $json): array
    {
        return array_map($this->dataStructure(...), $this->artefacts($json, 'dataStructures'));
    }

    /**
     * Unisce i keyValues di tutte le cubeRegion incluse dei content constraint presenti.
     *
     * @throws ResponseParseException
     */
    public function parseAvailableValues(string $json): AvailableValues
    {
        $data = JsonNode::decode($json)->get('data');
        $constraints = [...$data->list('contentConstraints'), ...$data->list('dataConstraints')];
        $values = [];
        foreach ($constraints as $constraint) {
            foreach ($constraint->list('cubeRegions') as $region) {
                if (false === $region->optional('isIncluded')?->asBool()) {
                    continue;
                }

                foreach ($region->list('keyValues') as $keyValue) {
                    $id = $keyValue->string('id');
                    $codes = array_map(static fn (JsonNode $code): string => $code->asString(), $keyValue->list('values'));
                    $values[$id] = array_values(array_unique([...$values[$id] ?? [], ...$codes]));
                }
            }
        }

        return new AvailableValues($values);
    }

    /**
     * @throws ResponseParseException
     *
     * @return list<JsonNode>
     */
    private function artefacts(string $json, string $collection): array
    {
        return JsonNode::decode($json)->get('data')->list($collection);
    }

    /**
     * @throws ResponseParseException
     */
    private function dataStructure(JsonNode $node): DataStructure
    {
        $components = $node->get('dataStructureComponents');
        $dimensionList = $components->optional('dimensionList');
        $dimensions = array_map($this->component(...), $dimensionList?->list('dimensions') ?? []);
        usort($dimensions, static fn (Component $a, Component $b): int => $a->position <=> $b->position);
        // Posizioni normalizzate a base 0 nell'ordine della chiave (SDMX-JSON 2.0 parte da 1).
        $dimensions = array_map(
            static fn (Component $dimension, int $index): Component => $dimension->withPosition($index),
            $dimensions,
            array_keys($dimensions),
        );
        $timeNode = $dimensionList?->optional('timeDimension') ?? ($dimensionList?->list('timeDimensions') ?? [])[0] ?? null;
        $measureList = $components->optional('measureList');
        $measure = $measureList?->optional('primaryMeasure') ?? ($measureList?->list('measures') ?? [])[0] ?? null;

        return new DataStructure(
            $this->reference($node),
            $node->string('name'),
            $node->localized('names'),
            $dimensions,
            null === $timeNode ? null : $this->component($timeNode)->withPosition(\count($dimensions)),
            array_map($this->component(...), $components->optional('attributeList')?->list('attributes') ?? []),
            $measure?->string('id'),
        );
    }

    /**
     * @throws ResponseParseException
     */
    private function component(JsonNode $node): Component
    {
        $enumeration = $node->optional('localRepresentation')?->optionalString('enumeration');

        return new Component(
            $node->string('id'),
            $node->optional('position')?->asInt(),
            null === $enumeration ? null : $this->urn($enumeration, $node->path),
            $node->optionalString('conceptIdentity'),
            $node->optionalString('assignmentStatus') ?? $node->optionalString('usage'),
        );
    }

    /**
     * @throws ResponseParseException
     */
    private function reference(JsonNode $node): ArtefactReference
    {
        try {
            return new ArtefactReference(
                $node->string('agencyID'),
                $node->string('id'),
                $node->optionalString('version') ?? '1.0',
            );
        } catch (InvalidArgumentException $invalidArgumentException) {
            throw ResponseParseException::unexpected($node->path, 'un riferimento valido ('.$invalidArgumentException->getMessage().')');
        }
    }

    /**
     * @throws ResponseParseException
     */
    private function urn(string $urn, string $path): ArtefactReference
    {
        try {
            return ArtefactReference::fromUrn($urn);
        } catch (InvalidArgumentException $invalidArgumentException) {
            throw ResponseParseException::unexpected($path, 'un URN valido ('.$invalidArgumentException->getMessage().')');
        }
    }

    /**
     * @throws ResponseParseException
     *
     * @return list<Annotation>
     */
    private function annotations(JsonNode $node): array
    {
        return array_map(
            static fn (JsonNode $annotation): Annotation => new Annotation(
                $annotation->optionalString('id'),
                $annotation->optionalString('type'),
                $annotation->optionalString('title'),
                $annotation->optionalString('text'),
            ),
            $node->list('annotations'),
        );
    }
}
