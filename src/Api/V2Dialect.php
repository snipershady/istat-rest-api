<?php

declare(strict_types=1);

namespace Istatrestapi\Api;

use Istatrestapi\Http\MediaType;
use Istatrestapi\Model\ComponentValue;
use Istatrestapi\Model\DataSet;
use Istatrestapi\Model\Observation;
use Istatrestapi\Model\Series;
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
use Istatrestapi\Query\TimePeriod;
use Override;

/**
 * SDMX REST 2.x (SDMX 3.0), sotto "/v2".
 *
 * Differenze rispetto alla v1 gestite qui:
 * - versioni: "latest" diventa "~", "all" diventa "*"; id "all" diventa "*";
 * - chiavi: wildcard "*" al posto del segmento vuoto;
 * - detail dei dati: tradotto in attributes/measures;
 * - contentconstraint si chiama dataconstraint.
 *
 * Limiti del servizio ISTAT v2 (verificati a dicembre 2026), compensati lato client in refine():
 * - più chiavi separate da virgola o codici uniti da "+" producono una risposta vuota: le dimensioni
 *   con più codici vengono richieste con "*" e le serie filtrate dopo la risposta;
 * - c[TIME_PERIOD] rispetta "ge:" ma non "le:": viene inviato solo l'inizio e la fine si applica
 *   alle osservazioni ricevute.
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
                'c[TIME_PERIOD]' => $this->periodFilter($query->startPeriod),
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
                'c[TIME_PERIOD]' => $this->periodFilter($query->startPeriod),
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

    #[Override]
    public function refine(DataQuery $query, DataSet $dataSet): DataSet
    {
        if (!$this->needsRefinement($query)) {
            return $dataSet;
        }

        $series = [];
        foreach ($dataSet->series as $candidate) {
            $codes = array_values(array_map(static fn (ComponentValue $value): string => $value->id, $candidate->dimensions));
            if (!$query->key->matches($codes)) {
                continue;
            }

            $observations = array_values(array_filter(
                $candidate->observations,
                static fn (Observation $observation): bool => TimePeriod::within($observation->period, $query->startPeriod, $query->endPeriod),
            ));
            if ([] !== $observations || [] === $candidate->observations) {
                $series[] = new Series($candidate->dimensions, $candidate->attributes, $observations);
            }
        }

        return new DataSet($dataSet->name, $series);
    }

    private function needsRefinement(DataQuery $query): bool
    {
        if (null !== $query->endPeriod) {
            return true;
        }

        return array_any($query->key->dimensions, static fn (array $codes): bool => \count($codes) > 1);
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
     * Chiave v2: "*" per tutto e per le dimensioni libere o con più codici (filtrate poi in refine()).
     */
    private function key(DataKey $key): string
    {
        if ($key->isAll()) {
            return self::WILDCARD;
        }

        return implode('.', array_map(
            static fn (array $codes): string => 1 === \count($codes) ? $codes[0] : self::WILDCARD,
            $key->dimensions,
        ));
    }

    private function periodFilter(?string $start): ?string
    {
        return null === $start ? null : 'ge:'.$start;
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
