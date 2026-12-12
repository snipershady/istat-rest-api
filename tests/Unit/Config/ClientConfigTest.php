<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Config;

use InvalidArgumentException;
use Istatrestapi\Config\ClientConfig;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ClientConfig::class)]
final class ClientConfigTest extends TestCase
{
    public function testDefaultsPointToIstat(): void
    {
        $config = new ClientConfig();

        self::assertSame('https://esploradati.istat.it/SDMXWS/rest', $config->baseUrl);
        self::assertSame('IT1', $config->agencyId);
        self::assertSame('it', $config->language);
    }

    public function testTrailingSlashAndWhitespaceAreRemoved(): void
    {
        $config = new ClientConfig(' http://localhost:8080/rest/ ', 'ESTAT', null);

        self::assertSame('http://localhost:8080/rest', $config->baseUrl);
        self::assertSame('ESTAT', $config->agencyId);
        self::assertNull($config->language);
    }

    /**
     * @return iterable<string, array{string, string, ?string}>
     */
    public static function invalidProvider(): iterable
    {
        yield 'schema non http' => ['ftp://example.org', 'IT1', 'it'];
        yield 'senza host' => ['https://', 'IT1', 'it'];
        yield 'non url' => ['istat', 'IT1', 'it'];
        yield 'agency vuota' => [ClientConfig::DEFAULT_BASE_URL, '', 'it'];
        yield 'agency con slash' => [ClientConfig::DEFAULT_BASE_URL, 'IT1/x', 'it'];
        yield 'lingua non valida' => [ClientConfig::DEFAULT_BASE_URL, 'IT1', 'it;q=1'];
    }

    #[DataProvider('invalidProvider')]
    public function testInvalidValuesAreRejected(string $baseUrl, string $agency, ?string $language): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ClientConfig($baseUrl, $agency, $language);
    }

    public function testRegionalLanguageTagIsAccepted(): void
    {
        self::assertSame('en-US', new ClientConfig(language: 'en-US')->language);
    }
}
