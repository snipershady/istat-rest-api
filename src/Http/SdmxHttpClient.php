<?php

declare(strict_types=1);

namespace Istatrestapi\Http;

use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Exception\HttpErrorException;
use Istatrestapi\Exception\NotFoundException;
use Istatrestapi\Exception\TransportException;
use Istatrestapi\Query\QueryInterface;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * Esegue le query SDMX via PSR-18 e traduce gli errori HTTP in eccezioni tipizzate.
 */
final readonly class SdmxHttpClient
{
    public function __construct(
        private ClientInterface $httpClient,
        private RequestFactoryInterface $requestFactory,
        private ClientConfig $config,
    ) {
    }

    /**
     * Restituisce il corpo della risposta.
     *
     * @throws TransportException
     * @throws NotFoundException
     * @throws HttpErrorException
     */
    public function fetch(QueryInterface $query, MediaType $accept): string
    {
        $uri = $this->buildUri($query);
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
        $uri = $this->config->baseUrl.'/'.$query->path();
        $parameters = $query->parameters();
        if ([] !== $parameters) {
            $uri .= '?'.http_build_query($parameters, '', '&', \PHP_QUERY_RFC3986);
        }

        return $uri;
    }
}
