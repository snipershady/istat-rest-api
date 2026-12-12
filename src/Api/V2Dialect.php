<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

use Istatrestapi\Http\MediaType;
use Istatrestapi\Parser\DataParserInterface;
use Istatrestapi\Parser\V2DataParser;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\AvailabilityQuery;
use Istatrestapi\Query\DataDetail;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\References;
use Istatrestapi\Query\StructureDetail;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use Override;

/**
 * SDMX REST 2.x (SDMX 3.0), sotto "/v2".
 *
 * Differenze rispetto alla v1 gestite qui:
 * - versioni: "latest" diventa "~", "all" diventa "*"; id "all" diventa "*";
 * - chiavi: wildcard "*" al posto del segmento vuoto; più codici per dimensione diventano
 *   più chiavi separate da virgola (prodotto cartesiano);
 * - periodi: filtro c[TIME_PERIOD]=ge:...+le:... al posto di startPeriod/endPeriod;
 * - detail dei dati: tradotto in attributes/measures;
 * - contentconstraint si chiama dataconstraint.
 */
final readonly class V2Dialect implements ApiDialectInterface
{
    private const string PREFIX = 'v2/';

    private const string WILDCARD = '*';

    #[Override]
    public function version(): ApiVersion
    {
        return ApiVersion::V2;
    }

    #[Override]
    public function structure(StructureQuery $query): RestRequest
    {
        $type = StructureType::ContentConstraint === $query->type ? 'dataconstraint' : $query->type->value;

        return new RestRequest(
            self::PREFIX.'structure/'.$type.'/'.$this->artefactPath($query->reference),
            $this->withoutNulls([
                'detail' => StructureDetail::Full === $query->detail ? null : $query->detail->value,
                'references' => References::None === $query->references ? null : $query->references->value,
            ]),
        );
    }

    #[Override]
    public function data(DataQuery $query): RestRequest
    {
        [$attributes, $measures] = match ($query->detail) {
            DataDetail::Full => [null, null],
            DataDetail::DataOnly => ['none', null],
            DataDetail::SeriesKeysOnly => ['none', 'none'],
            DataDetail::NoData => [null, 'none'],
        };

        return new RestRequest(
            self::PREFIX.'data/dataflow/'.$this->artefactPath($query->dataflow).'/'.$this->key($query->key),
            $this->withoutNulls([
                'c[TIME_PERIOD]' => $this->periodFilter($query->startPeriod, $query->endPeriod),
                'firstNObservations' => null === $query->firstNObservations ? null : (string) $query->firstNObservations,
                'lastNObservations' => null === $query->lastNObservations ? null : (string) $query->lastNObservations,
                'attributes' => $attributes,
                'measures' => $measures,
                'includeHistory' => $query->includeHistory ? 'true' : null,
            ]),
        );
    }

    #[Override]
    public function availability(AvailabilityQuery $query): RestRequest
    {
        $component = AvailabilityQuery::ALL_COMPONENTS === $query->componentId ? self::WILDCARD : $query->componentId;

        return new RestRequest(
            \sprintf(
                '%savailability/dataflow/%s/%s/%s',
                self::PREFIX,
                $this->artefactPath($query->dataflow),
                $this->key($query->key),
                $component,
            ),
            $this->withoutNulls([
                'mode' => $query->mode->value,
                'c[TIME_PERIOD]' => $this->periodFilter($query->startPeriod, $query->endPeriod),
            ]),
        );
    }

    #[Override]
    public function mediaType(ResponseKind $kind): MediaType
    {
        return match ($kind) {
            ResponseKind::Structure => MediaType::StructureJsonV2,
            ResponseKind::Data => MediaType::DataJsonV2,
            ResponseKind::DataCsv => MediaType::DataCsvV2,
        };
    }

    #[Override]
    public function dataParser(): DataParserInterface
    {
        return new V2DataParser();
    }

    private function artefactPath(ArtefactReference $reference): string
    {
        $id = 'all' === $reference->id ? self::WILDCARD : $reference->id;
        $version = match ($reference->version) {
            ArtefactReference::LATEST => '~',
            'all' => self::WILDCARD,
            default => $reference->version,
        };

        return $reference->agencyId.'/'.$id.'/'.$version;
    }

    /**
     * Chiave v2: "*" per tutto, "*" per le dimensioni libere, virgola tra chiavi alternative.
     */
    private function key(DataKey $key): string
    {
        if ($key->isAll()) {
            return self::WILDCARD;
        }

        $keys = [[]];
        foreach ($key->dimensions as $codes) {
            $expanded = [];
            foreach ($keys as $prefix) {
                foreach ([] === $codes ? [self::WILDCARD] : $codes as $code) {
                    $expanded[] = [...$prefix, $code];
                }
            }

            $keys = $expanded;
        }

        return implode(',', array_map(static fn (array $parts): string => implode('.', $parts), $keys));
    }

    private function periodFilter(?string $start, ?string $end): ?string
    {
        $conditions = array_filter([
            null === $start ? null : 'ge:'.$start,
            null === $end ? null : 'le:'.$end,
        ]);

        return [] === $conditions ? null : implode('+', $conditions);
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
