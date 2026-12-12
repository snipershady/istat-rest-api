<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

use DateTimeImmutable;
use Exception;
use Istatrestapi\Query\ArtefactReference;

/**
 * Dataflow (insieme di dati pubblicato) e riferimento alla sua Data Structure Definition.
 */
final readonly class Dataflow
{
    public const string ANNOTATION_LAST_UPDATE = 'LAST_UPDATE';

    public const string ANNOTATION_METADATA_URL = 'METADATA_URL';

    /**
     * @param array<string, string> $names
     * @param list<Annotation>      $annotations
     */
    public function __construct(
        public ArtefactReference $reference,
        public string $name,
        public array $names,
        public ?ArtefactReference $structure,
        public array $annotations = [],
    ) {
    }

    public function id(): string
    {
        return $this->reference->id;
    }

    public function nameIn(string $language): string
    {
        return $this->names[$language] ?? $this->name;
    }

    public function annotation(string $type): ?Annotation
    {
        return Annotated::findByType($this->annotations, $type);
    }

    /**
     * Data dell'ultimo aggiornamento dichiarata da ISTAT (annotazione LAST_UPDATE), se presente e valida.
     */
    public function lastUpdate(): ?DateTimeImmutable
    {
        $value = $this->annotation(self::ANNOTATION_LAST_UPDATE)?->title;
        if (null === $value) {
            return null;
        }

        try {
            return new DateTimeImmutable($value);
        } catch (Exception) {
            return null;
        }
    }

    /**
     * URL della scheda metadati, se presente.
     */
    public function metadataUrl(): ?string
    {
        return $this->annotation(self::ANNOTATION_METADATA_URL)?->text;
    }
}
