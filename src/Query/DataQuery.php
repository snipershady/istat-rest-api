<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;
use Override;

/**
 * Query sui dati: /data/{flowRef}/{key}?startPeriod=...&endPeriod=...
 */
final readonly class DataQuery implements QueryInterface
{
    public DataKey $key;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(
        public ArtefactReference $dataflow,
        ?DataKey $key = null,
        public ?string $startPeriod = null,
        public ?string $endPeriod = null,
        public ?int $firstNObservations = null,
        public ?int $lastNObservations = null,
        public DataDetail $detail = DataDetail::Full,
        public bool $includeHistory = false,
    ) {
        $this->key = $key ?? DataKey::all();
        TimePeriod::assertValid($startPeriod);
        TimePeriod::assertValid($endPeriod);
        if (null !== $firstNObservations && $firstNObservations < 1) {
            throw new InvalidArgumentException('firstNObservations deve essere >= 1');
        }

        if (null !== $lastNObservations && $lastNObservations < 1) {
            throw new InvalidArgumentException('lastNObservations deve essere >= 1');
        }
    }

    #[Override]
    public function path(): string
    {
        // Tutti i segmenti sono già validati su un alfabeto sicuro per il path: nessuna codifica necessaria.
        return 'data/'.$this->dataflow->toFlowRef().'/'.$this->key->toString();
    }

    #[Override]
    public function parameters(): array
    {
        return array_filter(
            [
                'startPeriod' => $this->startPeriod,
                'endPeriod' => $this->endPeriod,
                'firstNObservations' => null === $this->firstNObservations ? null : (string) $this->firstNObservations,
                'lastNObservations' => null === $this->lastNObservations ? null : (string) $this->lastNObservations,
                'detail' => DataDetail::Full === $this->detail ? null : $this->detail->value,
                'includeHistory' => $this->includeHistory ? 'true' : null,
            ],
            static fn (?string $value): bool => null !== $value,
        );
    }
}
