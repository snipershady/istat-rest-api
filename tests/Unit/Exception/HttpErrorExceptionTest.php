<?php

declare(strict_types=1);

namespace Istatrestapi\Tests\Unit\Exception;

use Istatrestapi\Exception\HttpErrorException;
use Istatrestapi\Exception\NotFoundException;
use Istatrestapi\Exception\TransportException;
use Istatrestapi\Tests\Support\FakeClientException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(HttpErrorException::class)]
#[CoversClass(NotFoundException::class)]
#[CoversClass(TransportException::class)]
final class HttpErrorExceptionTest extends TestCase
{
    public function testRetryableStatuses(): void
    {
        self::assertTrue(HttpErrorException::fromResponse('u', 429, 'Too Many Requests', '')->isRetryable());
        self::assertTrue(HttpErrorException::fromResponse('u', 500, 'Error', '')->isRetryable());
        self::assertFalse(HttpErrorException::fromResponse('u', 400, 'Bad Request', '')->isRetryable());
    }

    public function testBodyExcerptIsTruncated(): void
    {
        $exception = HttpErrorException::fromResponse('https://x', 400, 'Bad Request', str_repeat('è', 600));

        self::assertSame(500, mb_strlen($exception->bodyExcerpt));
        self::assertSame(400, $exception->getCode());
        self::assertSame('Il servizio ISTAT ha risposto 400 Bad Request per "https://x"', $exception->getMessage());
    }

    public function testNotFoundMessages(): void
    {
        self::assertSame('Nessun risultato per "u"', NotFoundException::forUri('u')->getMessage());
        self::assertSame(
            'Nessun artefatto "codelist" con id "X" nella risposta',
            NotFoundException::forArtefact('codelist', 'X')->getMessage(),
        );
    }

    public function testTransportExceptionWrapsPrevious(): void
    {
        $previous = new FakeClientException('boom');
        $exception = TransportException::fromClientException('https://x', $previous);

        self::assertSame($previous, $exception->getPrevious());
        self::assertSame('Richiesta HTTP verso "https://x" fallita: boom', $exception->getMessage());
    }
}
