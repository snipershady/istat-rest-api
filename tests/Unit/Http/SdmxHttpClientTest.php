<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Http;

use Istatrestapi\Api\ApiDialectInterface;
use Istatrestapi\Api\RestRequest;
use Istatrestapi\Api\V1Dialect;
use Istatrestapi\Api\V2Dialect;
use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Exception\HttpErrorException;
use Istatrestapi\Exception\NotFoundException;
use Istatrestapi\Exception\TransportException;
use Istatrestapi\Http\MediaType;
use Istatrestapi\Http\SdmxHttpClient;
use Istatrestapi\Query\ArtefactReference;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use Istatrestapi\Query\TimePeriod;
use Istatrestapi\Tests\Support\FakeClientException;
use Istatrestapi\Tests\Support\FakeHttpClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SdmxHttpClient::class)]
#[UsesClass(ClientConfig::class)]
#[UsesClass(RestRequest::class)]
#[UsesClass(V1Dialect::class)]
#[UsesClass(V2Dialect::class)]
#[UsesClass(ArtefactReference::class)]
#[UsesClass(StructureQuery::class)]
#[UsesClass(DataQuery::class)]
#[UsesClass(DataKey::class)]
#[UsesClass(TimePeriod::class)]
#[UsesClass(HttpErrorException::class)]
#[UsesClass(NotFoundException::class)]
#[UsesClass(TransportException::class)]
final class SdmxHttpClientTest extends TestCase
{
    private FakeHttpClient $http;

    #[Override]
    protected function setUp(): void
    {
        $this->http = new FakeHttpClient();
    }

    public function testSendsGetWithSdmxHeaders(): void
    {
        $this->http->willReturn(new Response(200, [], '{"ok":true}'));

        $body = $this->client()->fetch($this->codelistQuery(), MediaType::StructureJson);

        self::assertSame('{"ok":true}', $body);
        $request = $this->http->lastRequest();
        self::assertSame('GET', $request->getMethod());
        self::assertSame('https://esploradati.istat.it/SDMXWS/rest/codelist/IT1/CL_ITTER107/latest', (string) $request->getUri());
        self::assertSame('application/vnd.sdmx.structure+json;version=1.0', $request->getHeaderLine('Accept'));
        self::assertSame('it', $request->getHeaderLine('Accept-Language'));
        self::assertSame('gzip, deflate', $request->getHeaderLine('Accept-Encoding'));
    }

    public function testUsesDialectForPathAndDefaultMediaType(): void
    {
        $this->http->willReturn(new Response(200), new Response(200));
        $client = $this->client(dialect: new V2Dialect());

        $client->fetch($this->codelistQuery());
        self::assertSame('https://esploradati.istat.it/SDMXWS/rest/v2/structure/codelist/IT1/CL_ITTER107/~', (string) $this->http->lastRequest()->getUri());
        self::assertSame(MediaType::StructureJsonV2->value, $this->http->lastRequest()->getHeaderLine('Accept'));

        $client->fetch($this->codelistQuery(), MediaType::StructureXmlV3);
        self::assertSame(MediaType::StructureXmlV3->value, $this->http->lastRequest()->getHeaderLine('Accept'));
    }

    public function testQueryStringIsRfc3986Encoded(): void
    {
        $query = new DataQuery(new ArtefactReference('IT1', 'DF'), null, '2020', '2024');

        self::assertSame(
            'https://esploradati.istat.it/SDMXWS/rest/v2/data/dataflow/IT1/DF/~/*?c%5BTIME_PERIOD%5D=ge%3A2020%2Ble%3A2024',
            $this->client(dialect: new V2Dialect())->buildUri($query),
        );
    }

    public function testOmitsLanguageHeaderWhenNotConfigured(): void
    {
        $this->http->willReturn(new Response(200));

        $this->client(new ClientConfig(language: null))->fetch($this->codelistQuery(), MediaType::StructureJson);

        self::assertFalse($this->http->lastRequest()->hasHeader('Accept-Language'));
    }

    public function testBuildsQueryString(): void
    {
        $query = new DataQuery(new ArtefactReference('IT1', 'DF'), DataKey::fromString('A.IT+ITC1'), '2020', '2024');

        self::assertSame(
            'https://esploradati.istat.it/SDMXWS/rest/data/IT1,DF/A.IT+ITC1?startPeriod=2020&endPeriod=2024',
            $this->client()->buildUri($query),
        );
    }

    public function testNotFoundIsTranslated(): void
    {
        $this->http->willReturn(new Response(404, [], 'Could not find requested structures'));

        $this->expectException(NotFoundException::class);
        $this->expectExceptionCode(404);

        $this->client()->fetch($this->codelistQuery(), MediaType::StructureJson);
    }

    public function testHttpErrorKeepsStatusAndBody(): void
    {
        $this->http->willReturn(new Response(503, [], '  Service Unavailable  '));

        try {
            $this->client()->fetch($this->codelistQuery(), MediaType::StructureJson);
            self::fail('Eccezione attesa');
        } catch (HttpErrorException $httpErrorException) {
            self::assertSame(503, $httpErrorException->statusCode);
            self::assertSame('Service Unavailable', $httpErrorException->bodyExcerpt);
            self::assertStringContainsString('CL_ITTER107', $httpErrorException->uri);
            self::assertTrue($httpErrorException->isRetryable());
        }
    }

    public function testRedirectStatusIsAnError(): void
    {
        $this->http->willReturn(new Response(302));

        $this->expectException(HttpErrorException::class);

        $this->client()->fetch($this->codelistQuery(), MediaType::StructureJson);
    }

    public function testInformationalStatusIsAnError(): void
    {
        $this->http->willReturn(new Response(100));

        $this->expectException(HttpErrorException::class);

        $this->client()->fetch($this->codelistQuery(), MediaType::StructureJson);
    }

    public function testClientExceptionBecomesTransportException(): void
    {
        $this->http->willReturn(new FakeClientException('timeout'));

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('timeout');

        $this->client()->fetch($this->codelistQuery(), MediaType::StructureJson);
    }

    private function client(ClientConfig $config = new ClientConfig(), ApiDialectInterface $dialect = new V1Dialect()): SdmxHttpClient
    {
        return new SdmxHttpClient($this->http, new Psr17Factory(), $config, $dialect);
    }

    private function codelistQuery(): StructureQuery
    {
        return new StructureQuery(StructureType::Codelist, new ArtefactReference('IT1', 'CL_ITTER107'));
    }
}
