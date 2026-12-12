<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Http;

use InvalidArgumentException;
use Istatrestapi\Http\RateLimitedHttpClient;
use Istatrestapi\Tests\Support\FakeClock;
use Istatrestapi\Tests\Support\FakeHttpClient;
use Istatrestapi\Time\SystemClock;
use Istatrestapi\Time\SystemSleeper;
use Nyholm\Psr7\Request;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RateLimitedHttpClient::class)]
#[UsesClass(SystemClock::class)]
#[UsesClass(SystemSleeper::class)]
final class RateLimitedHttpClientTest extends TestCase
{
    public function testRequestsWithinLimitDoNotWait(): void
    {
        $clock = new FakeClock();
        $inner = new FakeHttpClient()->willReturn(new Response(200), new Response(201));
        $client = new RateLimitedHttpClient($inner, 2, 60, $clock, $clock);

        self::assertSame(200, $client->sendRequest(new Request('GET', '/a'))->getStatusCode());
        self::assertSame(201, $client->sendRequest(new Request('GET', '/b'))->getStatusCode());
        self::assertSame([], $clock->sleeps);
        self::assertCount(2, $inner->requests);
    }

    public function testWaitsUntilOldestRequestLeavesWindow(): void
    {
        $clock = new FakeClock();
        $inner = new FakeHttpClient()->willReturn(new Response(200), new Response(200), new Response(200));
        $client = new RateLimitedHttpClient($inner, 2, 60, $clock, $clock);

        $client->sendRequest(new Request('GET', '/1'));

        $clock->advance(10_000_000);
        $client->sendRequest(new Request('GET', '/2'));
        $clock->advance(5_000_000);
        $client->sendRequest(new Request('GET', '/3'));

        // La prima richiesta (t=0) esce dalla finestra a t=60s; ora siamo a t=15s.
        self::assertSame([45_000_000], $clock->sleeps);
        self::assertCount(3, $inner->requests);
    }

    public function testExpiredRequestsFreeTheWindow(): void
    {
        $clock = new FakeClock();
        $inner = new FakeHttpClient()->willReturn(new Response(200), new Response(200));
        $client = new RateLimitedHttpClient($inner, 1, 1, $clock, $clock);

        $client->sendRequest(new Request('GET', '/1'));

        $clock->advance(1_000_000);
        $client->sendRequest(new Request('GET', '/2'));

        self::assertSame([], $clock->sleeps);
    }

    public function testDefaultsMatchIstatPolicy(): void
    {
        $inner = new FakeHttpClient()->willReturn(new Response(204));
        self::assertSame(204, new RateLimitedHttpClient($inner)->sendRequest(new Request('GET', '/'))->getStatusCode());
    }

    public function testRejectsInvalidMaxRequests(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new RateLimitedHttpClient(new FakeHttpClient(), 0);
    }

    public function testRejectsInvalidWindow(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new RateLimitedHttpClient(new FakeHttpClient(), 1, 0);
    }
}
