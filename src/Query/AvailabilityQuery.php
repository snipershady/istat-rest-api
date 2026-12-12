<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;
use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\ResponseKind;
use Istatrestapi\Api\RestRequest;
use Override;

/**
 * Query sui valori disponibili (availableconstraint in v1, availability in v2).
 */
final readonly class AvailabilityQuery implements QueryInterface
{
    public const string ALL_COMPONENTS = 'all';

    private const string COMPONENT_PATTERN = '/^[A-Za-z][A-Za-z0-9_\-]*$/';

    public DataKey $key;

    /**
     * @param string $componentId id della dimensione di interesse, o "all"
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        public ArtefactReference $dataflow,
        ?DataKey $key = null,
        public string $componentId = self::ALL_COMPONENTS,
        public AvailabilityMode $mode = AvailabilityMode::Available,
        public ?string $startPeriod = null,
        public ?string $endPeriod = null,
    ) {
        $this->key = $key ?? DataKey::all();
        if (1 !== preg_match(self::COMPONENT_PATTERN, $componentId)) {
            throw new InvalidArgumentException(\sprintf('Id componente non valido: "%s"', $componentId));
        }

        TimePeriod::assertValid($startPeriod);
        TimePeriod::assertValid($endPeriod);
    }

    #[Override]
    public function toRequest(ApiDialectInterface $dialect): RestRequest
    {
        return $dialect->availability($this);
    }

    #[Override]
    public function responseKind(): ResponseKind
    {
        return ResponseKind::Structure;
    }
}
