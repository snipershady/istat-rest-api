<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Integration;

use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Http\RateLimitedHttpClient;
use Istatrestapi\IstatClient;
use Istatrestapi\Model\Code;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Nyholm\Psr7\Factory\Psr17Factory;
use Override;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

/**
 * Test contro il vero endpoint ISTAT. Disattivati di default: ISTAT limita a 5 richieste/minuto
 * per IP (oltre, blocco di 1-2 giorni) e le risposte possono richiedere minuti.
 *
 * Esecuzione: ISTAT_INTEGRATION=1 composer test:integration
 */
#[CoversNothing]
final class IstatClientIntegrationTest extends TestCase
{
    private static ?IstatClient $client = null;

    private static ?IstatClient $clientV2 = null;

    private static ?RateLimitedHttpClient $http = null;

    #[Override]
    protected function setUp(): void
    {
        if ('1' !== getenv('ISTAT_INTEGRATION')) {
            self::markTestSkipped('Impostare ISTAT_INTEGRATION=1 per interrogare il servizio reale.');
        }
    }

    public function testMunicipalitiesAreAvailable(): void
    {
        $territories = $this->client()->territories();

        self::assertGreaterThan(7_000, \count($territories->municipalities()));
        self::assertSame('Torino', $territories->find('001272')?->name);
    }

    public function testAtecoSections(): void
    {
        $ateco = $this->client()->ateco();

        self::assertContains('A', array_map(static fn (Code $code): string => $code->id, $ateco->sections()));
        self::assertSame(AtecoLevel::Division, AtecoLevel::classify($ateco->find('01') ?? self::fail('Divisione 01 assente')));
    }

    public function testPopulationData(): void
    {
        $client = $this->client();
        $dataSet = $client->data(new DataQuery(
            $client->reference('22_289_DF_DCIS_POPRES1_1'),
            DataKey::fromString('A.IT.JAN.9.TOTAL.99'),
            lastNObservations: 1,
        ));

        self::assertCount(1, $dataSet);
        self::assertGreaterThan(50_000_000, $dataSet->series[0]->observations[0]->numericValue());
    }

    public function testV2AtecoCodelist(): void
    {
        $ateco = $this->clientV2()->ateco();

        self::assertSame(AtecoLevel::Division, AtecoLevel::classify($ateco->find('01') ?? self::fail('Divisione 01 assente')));
        self::assertSame('Ateco 2007', $ateco->codelist->names['it'] ?? null);
    }

    public function testV2PopulationData(): void
    {
        $client = $this->clientV2();
        $dataSet = $client->data(new DataQuery(
            $client->reference('22_289_DF_DCIS_POPRES1_1'),
            DataKey::fromString('A.IT.JAN.9.TOTAL.99'),
            lastNObservations: 1,
        ));

        self::assertCount(1, $dataSet);
        self::assertGreaterThan(50_000_000, $dataSet->series[0]->observations[0]->numericValue());
    }

    private function client(): IstatClient
    {
        return self::$client ??= new IstatClient($this->http(), new Psr17Factory());
    }

    private function clientV2(): IstatClient
    {
        return self::$clientV2 ??= new IstatClient($this->http(), new Psr17Factory(), new ClientConfig(apiVersion: ApiVersion::V2));
    }

    /**
     * Un solo limiter condiviso tra v1 e v2: il limite ISTAT è per IP, non per versione.
     */
    private function http(): RateLimitedHttpClient
    {
        if (!self::$http instanceof RateLimitedHttpClient) {
            $factory = new Psr17Factory();
            self::$http = new RateLimitedHttpClient(new Psr18Client(HttpClient::create(['timeout' => 600, 'max_duration' => 900]), $factory, $factory));
        }

        return self::$http;
    }
}
