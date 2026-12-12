<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Serie temporale identificata dai valori delle dimensioni.
 */
final readonly class Series
{
    /**
     * @param array<string, ComponentValue> $dimensions   per id di dimensione, in ordine di chiave
     * @param array<string, ComponentValue> $attributes   per id di attributo
     * @param list<Observation>             $observations ordinate per periodo
     */
    public function __construct(
        public array $dimensions,
        public array $attributes,
        public array $observations,
    ) {
    }

    public function key(): string
    {
        return implode('.', array_map(static fn (ComponentValue $value): string => $value->id, $this->dimensions));
    }

    public function dimension(string $id): ?ComponentValue
    {
        return $this->dimensions[$id] ?? null;
    }

    public function observation(string $period): ?Observation
    {
        return array_find($this->observations, static fn (Observation $observation): bool => $observation->period === $period);
    }

    /**
     * @return array<string, ?float> valore numerico per periodo
     */
    public function toArray(): array
    {
        $values = [];
        foreach ($this->observations as $observation) {
            $values[$observation->period] = $observation->numericValue();
        }

        return $values;
    }
}
