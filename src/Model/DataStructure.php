<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

use InvalidArgumentException;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\DataKey;

/**
 * Data Structure Definition: dimensioni (in ordine di chiave), dimensione temporale, attributi e misura.
 */
final readonly class DataStructure
{
    /**
     * @param array<string, string> $names
     * @param list<Component>       $dimensions ordinate per posizione
     * @param list<Component>       $attributes
     */
    public function __construct(
        public ArtefactReference $reference,
        public string $name,
        public array $names,
        public array $dimensions,
        public ?Component $timeDimension,
        public array $attributes,
        public ?string $primaryMeasureId,
    ) {
    }

    public function dimension(string $id): ?Component
    {
        return array_find($this->dimensions, static fn (Component $dimension): bool => $dimension->id === $id);
    }

    /**
     * @return list<string>
     */
    public function dimensionIds(): array
    {
        return array_map(static fn (Component $dimension): string => $dimension->id, $this->dimensions);
    }

    /**
     * Costruisce una chiave di serie a partire da un filtro per id di dimensione; le dimensioni
     * non indicate restano wildcard.
     *
     * @param array<string, string|list<string>> $filters es. ['FREQ' => 'A', 'REF_AREA' => ['IT', 'ITC1']]
     *
     * @throws InvalidArgumentException se un filtro non corrisponde ad alcuna dimensione
     */
    public function keyFor(array $filters): DataKey
    {
        $unknown = array_diff(array_keys($filters), $this->dimensionIds());
        if ([] !== $unknown) {
            throw new InvalidArgumentException(\sprintf('Dimensioni sconosciute per %s: %s', $this->reference->id, implode(', ', $unknown)));
        }

        return DataKey::fromDimensions(array_map(
            static fn (Component $dimension): string|array|null => $filters[$dimension->id] ?? null,
            $this->dimensions,
        ));
    }
}
