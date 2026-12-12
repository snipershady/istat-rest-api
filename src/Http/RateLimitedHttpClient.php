<?php

declare(strict_types=1);

namespace Istatrestapi\Http;

use InvalidArgumentException;
use Istatrestapi\Time\SleeperInterface;
use Istatrestapi\Time\SystemClock;
use Istatrestapi\Time\SystemSleeper;
use Override;
use Psr\Clock\ClockInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Decorator PSR-18 che limita le richieste con una finestra mobile.
 *
 * ISTAT consente al massimo 5 richieste al minuto per IP: oltre questa soglia l'IP
 * viene bloccato per 1-2 giorni. Il default rispetta quel limite.
 */
final class RateLimitedHttpClient implements ClientInterface
{
    public const int ISTAT_MAX_REQUESTS = 5;

    public const int ISTAT_WINDOW_SECONDS = 60;

    /** @var list<int> istanti (microsecondi) delle richieste nella finestra corrente */
    private array $timestamps = [];

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(
        private readonly ClientInterface $inner,
        private readonly int $maxRequests = self::ISTAT_MAX_REQUESTS,
        private readonly int $windowSeconds = self::ISTAT_WINDOW_SECONDS,
        private readonly ClockInterface $clock = new SystemClock(),
        private readonly SleeperInterface $sleeper = new SystemSleeper(),
    ) {
        if ($maxRequests < 1) {
            throw new InvalidArgumentException('maxRequests deve essere >= 1');
        }

        if ($windowSeconds < 1) {
            throw new InvalidArgumentException('windowSeconds deve essere >= 1');
        }
    }

    #[Override]
    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->waitForSlot();
        $this->timestamps[] = $this->nowMicro();

        return $this->inner->sendRequest($request);
    }

    private function waitForSlot(): void
    {
        $window = $this->windowSeconds * 1_000_000;
        $now = $this->nowMicro();
        $this->timestamps = array_values(array_filter(
            $this->timestamps,
            static fn (int $timestamp): bool => $now - $timestamp < $window,
        ));
        if (\count($this->timestamps) < $this->maxRequests) {
            return;
        }

        // La finestra è piena: attende che la richiesta più vecchia ne esca.
        $oldest = $this->timestamps[0];
        $this->sleeper->sleep($oldest + $window - $now);
        array_shift($this->timestamps);
    }

    private function nowMicro(): int
    {
        $now = $this->clock->now();

        return $now->getTimestamp() * 1_000_000 + (int) $now->format('u');
    }
}
