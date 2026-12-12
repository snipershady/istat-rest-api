<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Osservazione di una serie: periodo, valore grezzo e attributi.
 */
final readonly class Observation
{
    /**
     * @param array<string, ComponentValue> $attributes per id di attributo
     */
    public function __construct(
        public string $period,
        public ?string $value,
        public array $attributes = [],
    ) {
    }

    /**
     * Valore numerico, o null se mancante o non numerico.
     */
    public function numericValue(): ?float
    {
        return null !== $this->value && is_numeric($this->value) ? (float) $this->value : null;
    }
}
