<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

use Countable;
use Istatrestapi\Query\ArtefactReference;
use Override;

/**
 * Codelist SDMX con i relativi codici (eventualmente gerarchici tramite parentId).
 */
final readonly class Codelist implements Countable
{
    /** @var array<string, Code> */
    private array $index;

    /**
     * @param array<string, string> $names
     * @param list<Code>            $codes
     */
    public function __construct(
        public ArtefactReference $reference,
        public string $name,
        public array $names,
        public array $codes,
    ) {
        $index = [];
        foreach ($codes as $code) {
            $index[$code->id] = $code;
        }

        $this->index = $index;
    }

    #[Override]
    public function count(): int
    {
        return \count($this->codes);
    }

    public function find(string $id): ?Code
    {
        return $this->index[$id] ?? null;
    }

    /**
     * Codici figli diretti di $parentId.
     *
     * @return list<Code>
     */
    public function childrenOf(string $parentId): array
    {
        return $this->filter(static fn (Code $code): bool => $code->parentId === $parentId);
    }

    /**
     * Codici senza genitore.
     *
     * @return list<Code>
     */
    public function roots(): array
    {
        return $this->filter(static fn (Code $code): bool => null === $code->parentId);
    }

    /**
     * Risale la gerarchia da $id fino alla radice (esclusa la voce stessa), dal genitore più vicino.
     *
     * @return list<Code>
     */
    public function ancestorsOf(string $id): array
    {
        $ancestors = [];
        $visited = [$id => true];
        $current = $this->find($id);
        while ($current instanceof Code && null !== $current->parentId && !isset($visited[$current->parentId])) {
            $visited[$current->parentId] = true;
            $current = $this->find($current->parentId);
            if ($current instanceof Code) {
                $ancestors[] = $current;
            }
        }

        return $ancestors;
    }

    /**
     * @param callable(Code): bool $predicate
     *
     * @return list<Code>
     */
    public function filter(callable $predicate): array
    {
        return array_values(array_filter($this->codes, $predicate));
    }

    /**
     * Ricerca case-insensitive per sottostringa nel nome (in qualsiasi lingua) o per prefisso del codice.
     *
     * @return list<Code>
     */
    public function search(string $term): array
    {
        $needle = mb_strtolower(trim($term));
        if ('' === $needle) {
            return [];
        }

        return $this->filter(static function (Code $code) use ($needle): bool {
            if (str_starts_with(mb_strtolower($code->id), $needle)) {
                return true;
            }

            return array_any([$code->name, ...array_values($code->names)], static fn ($name): bool => str_contains(mb_strtolower($name), $needle));
        });
    }
}
