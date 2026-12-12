<?php

declare(strict_types=1);

namespace Istatrestapi\Http;

use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Exception\HttpErrorException;
use Istatrestapi\Exception\NotFoundException;
use Istatrestapi\Exception\TransportException;
use Istatrestapi\Query\QueryInterface;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * Esegue le query SDMX via PSR-18, nella sintassi del dialetto configurato,
 * e traduce gli errori HTTP in eccezioni tipizzate.
 */
final readonly class SdmxHttpClient
{
    public function __construct(
        private ClientInterface $httpClient,
        private RequestFactoryInterface $requestFactory,
        private ClientConfig $config,
        private ApiDialectInterface $dialect,
    ) {
    }

    /**
     * Restituisce il corpo della risposta.
     *
     * @param MediaType|null $accept formato richiesto; null = formato JSON del dialetto per il tipo di query
     *
     * @throws TransportException
     * @throws NotFoundException
     * @throws HttpErrorException
     */
    public function fetch(QueryInterface $query, ?MediaType $accept = null): string
    {
        $uri = $this->buildUri($query);
        $accept ??= $this->dialect->mediaType($query->responseKind());
        $request = $this->requestFactory
            ->createRequest('GET', $uri)
            ->withHeader('Accept', $accept->value)
            ->withHeader('Accept-Encoding', 'gzip, deflate');
        if (null !== $this->config->language) {
            $request = $request->withHeader('Accept-Language', $this->config->language);
        }

        try {
            $response = $this->httpClient->sendRequest($request);
        } catch (ClientExceptionInterface $clientException) {
            throw TransportException::fromClientException($uri, $clientException);
        }

        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (404 === $status) {
            throw NotFoundException::forUri($uri);
        }

        if ($status < 200 || $status >= 300) {
            throw HttpErrorException::fromResponse($uri, $status, $response->getReasonPhrase(), $body);
        }

        return $body;
    }

    public function buildUri(QueryInterface $query): string
    {
        $request = $query->toRequest($this->dialect);
        $uri = $this->config->baseUrl.'/'.$request->path;
        if ([] !== $request->parameters) {
            $uri .= '?'.http_build_query($request->parameters, '', '&', \PHP_QUERY_RFC3986);
        }

        return $uri;
    }
}
