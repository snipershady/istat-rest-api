<?php

declare(strict_types=1);

namespace Istatrestapi\Exception;

use Psr\Http\Client\ClientExceptionInterface;

/**
 * Errore di rete o del client HTTP (timeout, DNS, connessione rifiutata...).
 */
final class TransportException extends IstatApiException
{
    public static function fromClientException(string $uri, ClientExceptionInterface $previous): self
    {
        return new self(\sprintf('Richiesta HTTP verso "%s" fallita: %s', $uri, $previous->getMessage()), 0, $previous);
    }
}
