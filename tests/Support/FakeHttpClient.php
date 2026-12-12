<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Support;

use LogicException;
use Override;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Client PSR-18 finto: restituisce risposte programmate e registra le richieste ricevute.
 */
final class FakeHttpClient implements ClientInterface
{
    /** @var list<RequestInterface> */
    public array $requests = [];

    /** @var list<ResponseInterface|ClientExceptionInterface> */
    private array $queue = [];

    public function willReturn(ResponseInterface|ClientExceptionInterface ...$outcomes): self
    {
        $this->queue = [...$this->queue, ...array_values($outcomes)];

        return $this;
    }

    #[Override]
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;
        $outcome = array_shift($this->queue) ?? throw new LogicException('Nessuna risposta programmata');
        if ($outcome instanceof ClientExceptionInterface) {
            throw $outcome;
        }

        return $outcome;
    }

    public function lastRequest(): RequestInterface
    {
        return $this->requests[\count($this->requests) - 1] ?? throw new LogicException('Nessuna richiesta inviata');
    }
}
