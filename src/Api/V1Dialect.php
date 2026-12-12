<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

use Istatrestapi\Http\MediaType;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Parser\DataParserInterface;
use Istatrestapi\Parser\V1DataParser;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataDetail;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\References;
use Istatrestapi\Query\StructureDetail;
use Istatrestapi\Query\StructureQuery;
use Override;

/**
 * SDMX REST 1.x (SDMX 2.1).
 *
 * Tutti i segmenti di path sono già validati su un alfabeto sicuro per gli URL: nessuna codifica necessaria.
 */
final readonly class V1Dialect implements ApiDialectInterface
{
    #[Override]
    public function version(): ApiVersion
    {
        return ApiVersion::V1;
    }

    #[Override]
    public function structure(StructureQuery $query): RestRequest
    {
        $reference = $query->reference;

        return new RestRequest(
            \sprintf('%s/%s/%s/%s', $query->type->value, $reference->agencyId, $reference->id, $reference->version),
            $this->withoutNulls([
                'detail' => StructureDetail::Full === $query->detail ? null : $query->detail->value,
                'references' => References::None === $query->references ? null : $query->references->value,
            ]),
        );
    }

    #[Override]
    public function data(DataQuery $query): RestRequest
    {
        return new RestRequest(
            'data/'.$query->dataflow->toFlowRef().'/'.$query->key->toString(),
            $this->withoutNulls([
                'startPeriod' => $query->startPeriod,
                'endPeriod' => $query->endPeriod,
                'firstNObservations' => null === $query->firstNObservations ? null : (string) $query->firstNObservations,
                'lastNObservations' => null === $query->lastNObservations ? null : (string) $query->lastNObservations,
                'detail' => DataDetail::Full === $query->detail ? null : $query->detail->value,
                'includeHistory' => $query->includeHistory ? 'true' : null,
            ]),
        );
    }

    #[Override]
    public function availability(AvailabilityQuery $query): RestRequest
    {
        return new RestRequest(
            \sprintf(
                'availableconstraint/%s/%s/all/%s',
                $query->dataflow->toFlowRef(),
                $query->key->toString(),
                $query->componentId,
            ),
            $this->withoutNulls([
                'mode' => $query->mode->value,
                'startPeriod' => $query->startPeriod,
                'endPeriod' => $query->endPeriod,
            ]),
        );
    }

    #[Override]
    public function mediaType(ResponseKind $kind): MediaType
    {
        return match ($kind) {
            ResponseKind::Structure => MediaType::StructureJson,
            ResponseKind::Data => MediaType::DataJson,
            ResponseKind::DataCsv => MediaType::DataCsv,
        };
    }

    #[Override]
    public function dataParser(): DataParserInterface
    {
        return new V1DataParser();
    }

    /**
     * Il servizio v1 esegue tutti i filtri: il risultato è già corretto.
     */
    #[Override]
    public function refine(DataQuery $query, DataSet $dataSet): DataSet
    {
        return $dataSet;
    }

    /**
     * @param array<string, ?string> $parameters
     *
     * @return array<string, string>
     */
    private function withoutNulls(array $parameters): array
    {
        return array_filter($parameters, static fn (?string $value): bool => null !== $value);
    }
}
