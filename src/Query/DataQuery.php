<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;
use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;
use Override;

/**
 * Query sui dati di un dataflow, con filtro per chiave e periodo.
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
    public function toRequest(ApiDialectInterface $dialect): RestRequest
    {
        return $dialect->data($this);
    }

    #[Override]
    public function responseKind(): ResponseKind
    {
        return ResponseKind::Data;
    }
}
