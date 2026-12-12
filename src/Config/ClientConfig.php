<?php

declare(strict_types=1);

namespace Istatrestapi\Config;

use InvalidArgumentException;
use Istatrestapi\Api\ApiVersion;

/**
 * Configurazione immutabile del client.
 */
final readonly class ClientConfig
{
    public const string DEFAULT_BASE_URL = 'https://esploradati.istat.it/SDMXWS/rest';

    public const string DEFAULT_AGENCY_ID = 'IT1';

    public const string DEFAULT_LANGUAGE = 'it';

    public string $baseUrl;

    /**
     * @param string      $baseUrl    radice REST (senza slash finale): per la v2 viene aggiunto "/v2"
     * @param string      $agencyId   agenzia di default per gli artefatti ("IT1" per ISTAT)
     * @param string|null $language   valore dell'header Accept-Language (null per non inviarlo)
     * @param ApiVersion  $apiVersion versione dell'API SDMX REST (v1 = SDMX 2.1, v2 = SDMX 3.0)
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        string $baseUrl = self::DEFAULT_BASE_URL,
        public string $agencyId = self::DEFAULT_AGENCY_ID,
        public ?string $language = self::DEFAULT_LANGUAGE,
        public ApiVersion $apiVersion = ApiVersion::V1,
    ) {
        $normalized = rtrim(trim($baseUrl), '/');
        $scheme = parse_url($normalized, \PHP_URL_SCHEME);
        $host = parse_url($normalized, \PHP_URL_HOST);
        if (!\in_array($scheme, ['http', 'https'], true) || !\is_string($host) || '' === $host) {
            throw new InvalidArgumentException(\sprintf('Base URL non valida: "%s"', $baseUrl));
        }

        if (1 !== preg_match('/^[A-Za-z][A-Za-z0-9_\-]*(\.[A-Za-z][A-Za-z0-9_\-]*)*$/', $agencyId)) {
            throw new InvalidArgumentException(\sprintf('Agency id non valido: "%s"', $agencyId));
        }

        if (null !== $language && 1 !== preg_match('/^[A-Za-z]{2,8}(-[A-Za-z0-9]{1,8})*$/', $language)) {
            throw new InvalidArgumentException(\sprintf('Lingua non valida: "%s"', $language));
        }

        $this->baseUrl = $normalized;
    }
}
