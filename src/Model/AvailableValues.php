<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Valori disponibili per ciascuna dimensione di un dataflow (risposta availableconstraint).
 */
final readonly class AvailableValues
{
    /**
     * @param array<string, list<string>> $values codici per id di componente
     */
    public function __construct(
        public array $values,
    ) {
    }

    /**
     * @return list<string>
     */
    public function for(string $componentId): array
    {
        return $this->values[$componentId] ?? [];
    }

    /**
     * @return list<string>
     */
    public function componentIds(): array
    {
        return array_keys($this->values);
    }
}
