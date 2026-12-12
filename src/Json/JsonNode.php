<?php

declare(strict_types=1);

namespace Istatrestapi\Json;

use Istatrestapi\Exception\ResponseParseException;
use JsonException;
use stdClass;

/**
 * Vista tipizzata e in sola lettura su un valore JSON decodificato.
 *
 * Il JSON è decodificato a oggetti (non ad array associativi) per distinguere sempre gli oggetti
 * dagli array: {"0": ..., "1": ...} resta un oggetto anche se le chiavi sono numeriche.
 *
 * Ogni accesso verifica il tipo e, in caso di discrepanza, solleva ResponseParseException
 * indicando il percorso (es. "$.data.codelists[0].id").
 */
final readonly class JsonNode
{
    private function __construct(
        private mixed $value,
        public string $path,
    ) {
    }

    /**
     * @throws ResponseParseException
     */
    public static function decode(string $json): self
    {
        if ('' === trim($json)) {
            throw ResponseParseException::emptyBody();
        }

        try {
            $value = json_decode($json, false, 512, \JSON_THROW_ON_ERROR | \JSON_BIGINT_AS_STRING);
        } catch (JsonException $jsonException) {
            throw ResponseParseException::invalidJson($jsonException);
        }

        return new self($value, '$');
    }

    public function has(string $key): bool
    {
        return $this->value instanceof stdClass && property_exists($this->value, $key) && null !== $this->value->{$key};
    }

    /**
     * @throws ResponseParseException
     */
    public function get(string $key): self
    {
        if (!$this->has($key)) {
            throw ResponseParseException::unexpected($this->path.'.'.$key, 'un valore presente');
        }

        /** @var stdClass $object */
        $object = $this->value;

        return new self($object->{$key}, $this->path.'.'.$key);
    }

    /**
     * @throws ResponseParseException
     */
    public function optional(string $key): ?self
    {
        return $this->has($key) ? $this->get($key) : null;
    }

    public function isNull(): bool
    {
        return null === $this->value;
    }

    /**
     * @throws ResponseParseException
     */
    public function asString(): string
    {
        return match (true) {
            \is_string($this->value) => $this->value,
            \is_int($this->value), \is_float($this->value) => (string) $this->value,
            default => throw ResponseParseException::unexpected($this->path, 'una stringa'),
        };
    }

    /**
     * @throws ResponseParseException
     */
    public function asInt(): int
    {
        if (!\is_int($this->value)) {
            throw ResponseParseException::unexpected($this->path, 'un intero');
        }

        return $this->value;
    }

    /**
     * @throws ResponseParseException
     */
    public function asBool(): bool
    {
        if (!\is_bool($this->value)) {
            throw ResponseParseException::unexpected($this->path, 'un booleano');
        }

        return $this->value;
    }

    /**
     * @throws ResponseParseException
     */
    public function string(string $key): string
    {
        return $this->get($key)->asString();
    }

    /**
     * @throws ResponseParseException
     */
    public function optionalString(string $key): ?string
    {
        return $this->optional($key)?->asString();
    }

    /**
     * Elementi di un array JSON (lista).
     *
     * @throws ResponseParseException
     *
     * @return list<self>
     */
    public function items(): array
    {
        if (!\is_array($this->value)) {
            throw ResponseParseException::unexpected($this->path, 'un array');
        }

        $items = [];
        // json_decode a oggetti produce array PHP solo per gli array JSON, quindi sempre liste.
        foreach (array_values($this->value) as $index => $item) {
            $items[] = new self($item, \sprintf('%s[%d]', $this->path, $index));
        }

        return $items;
    }

    /**
     * Coppie [chiave, valore] di un oggetto JSON, nell'ordine del documento.
     *
     * Restituisce coppie anziché un array associativo perché PHP convertirebbe in int
     * le chiavi numeriche ("0:1", "3"), perdendo il tipo stringa.
     *
     * @throws ResponseParseException
     *
     * @return list<array{string, self}>
     */
    public function entries(): array
    {
        if (!$this->value instanceof stdClass) {
            throw ResponseParseException::unexpected($this->path, 'un oggetto');
        }

        $entries = [];
        foreach (get_object_vars($this->value) as $key => $item) {
            $entries[] = [(string) $key, new self($item, $this->path.'.'.$key)];
        }

        return $entries;
    }

    /**
     * Lista opzionale: chiave assente o null => lista vuota.
     *
     * @throws ResponseParseException
     *
     * @return list<self>
     */
    public function list(string $key): array
    {
        return $this->optional($key)?->items() ?? [];
    }

    /**
     * Mappa di stringhe localizzate (es. "names": {"it": "...", "en": "..."}).
     *
     * @throws ResponseParseException
     *
     * @return array<string, string>
     */
    public function localized(string $key): array
    {
        $node = $this->optional($key);
        if (!$node instanceof self) {
            return [];
        }

        $texts = [];
        foreach ($node->entries() as [$language, $text]) {
            $texts[$language] = $text->asString();
        }

        return $texts;
    }
}
