<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;
use Override;

/**
 * Query availableconstraint: /availableconstraint/{flowRef}/{key}/all/{componentId}?mode=...
 */
final readonly class AvailabilityQuery implements QueryInterface
{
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
        public string $componentId = 'all',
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
    public function path(): string
    {
        return \sprintf(
            'availableconstraint/%s/%s/all/%s',
            $this->dataflow->toFlowRef(),
            $this->key->toString(),
            $this->componentId,
        );
    }

    #[Override]
    public function parameters(): array
    {
        return array_filter(
            [
                'mode' => $this->mode->value,
                'startPeriod' => $this->startPeriod,
                'endPeriod' => $this->endPeriod,
            ],
            static fn (?string $value): bool => null !== $value,
        );
    }
}
