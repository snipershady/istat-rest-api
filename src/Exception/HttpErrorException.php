<?php

declare(strict_types=1);

namespace Istatrestapi\Exception;

/**
 * Il servizio ha risposto con uno stato HTTP di errore (diverso da 404).
 */
final class HttpErrorException extends IstatApiException
{
    private const int MAX_BODY_EXCERPT = 500;

    private function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly string $uri,
        public readonly string $bodyExcerpt,
    ) {
        parent::__construct($message, $statusCode);
    }

    public static function fromResponse(string $uri, int $statusCode, string $reasonPhrase, string $body): self
    {
        $excerpt = mb_substr(trim($body), 0, self::MAX_BODY_EXCERPT);

        return new self(
            \sprintf('Il servizio ISTAT ha risposto %d %s per "%s"', $statusCode, $reasonPhrase, $uri),
            $statusCode,
            $uri,
            $excerpt,
        );
    }

    /**
     * Vero per gli stati che indicano throttling o indisponibilità temporanea.
     */
    public function isRetryable(): bool
    {
        return 429 === $this->statusCode || $this->statusCode >= 500;
    }
}
