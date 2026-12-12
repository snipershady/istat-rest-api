<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;
use Override;
use Stringable;

/**
 * Chiave di serie SDMX: un elenco ordinato di dimensioni, ciascuna con zero (wildcard) o più codici.
 *
 * Esempio: DataKey::fromDimensions(['A', 'IT', 'JAN', '9', 'TOTAL', null]) => "A.IT.JAN.9.TOTAL."
 */
final readonly class DataKey implements Stringable
{
    private const string CODE_PATTERN = '/^[A-Za-z0-9_@$\-]+$/';

    /**
     * @param list<list<string>> $dimensions
     *
     * @throws InvalidArgumentException
     */
    private function __construct(
        public array $dimensions,
    ) {
        foreach ($dimensions as $codes) {
            foreach ($codes as $code) {
                if (1 !== preg_match(self::CODE_PATTERN, $code)) {
                    throw new InvalidArgumentException(\sprintf('Codice di dimensione non valido: "%s"', $code));
                }
            }
        }
    }

    #[Override]
    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * Chiave che seleziona tutte le serie ("all").
     */
    public static function all(): self
    {
        return new self([]);
    }

    /**
     * @param list<string|list<string>|null> $dimensions per ogni dimensione: un codice, più codici (OR) o null/[] (wildcard)
     *
     * @throws InvalidArgumentException
     */
    public static function fromDimensions(array $dimensions): self
    {
        $normalized = [];
        foreach ($dimensions as $value) {
            $normalized[] = match (true) {
                null === $value => [],
                \is_string($value) => '' === $value ? [] : [$value],
                default => $value,
            };
        }

        return new self($normalized);
    }

    /**
     * Interpreta una chiave testuale, es. "A.IT+ITC1..9".
     *
     * @throws InvalidArgumentException
     */
    public static function fromString(string $key): self
    {
        if ('' === $key || 'all' === $key) {
            return self::all();
        }

        $dimensions = [];
        foreach (explode('.', $key) as $segment) {
            $dimensions[] = '' === $segment ? [] : explode('+', $segment);
        }

        return new self($dimensions);
    }

    /**
     * Vero se i codici di una serie (in ordine di dimensione) sono selezionati dalla chiave.
     * Una chiave di lunghezza diversa non esclude nulla.
     *
     * @param list<string> $codes
     */
    public function matches(array $codes): bool
    {
        if (\count($codes) !== \count($this->dimensions)) {
            return true;
        }

        return array_all($this->dimensions, static fn (array $selected, $position): bool => [] === $selected || \in_array($codes[$position], $selected, true));
    }

    public function isAll(): bool
    {
        return [] === $this->dimensions;
    }

    public function toString(): string
    {
        if ($this->isAll()) {
            return 'all';
        }

        return implode('.', array_map(static fn (array $codes): string => implode('+', $codes), $this->dimensions));
    }
}
