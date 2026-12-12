<?php

declare(strict_types=1);

namespace Istatrestapi\Exception;

use Throwable;

/**
 * La risposta non è un messaggio SDMX-JSON valido o non ha la forma attesa.
 */
final class ResponseParseException extends IstatApiException
{
    public static function invalidJson(Throwable $previous): self
    {
        return new self('La risposta non è JSON valido: '.$previous->getMessage(), 0, $previous);
    }

    /**
     * ISTAT risponde 200 con corpo vuoto alle query che non sa eseguire (es. più chiavi separate da virgola in v2).
     */
    public static function emptyBody(): self
    {
        return new self('Il servizio ha restituito una risposta vuota: la query potrebbe non essere supportata');
    }

    public static function unexpected(string $path, string $expected): self
    {
        return new self(\sprintf('Struttura inattesa in "%s": atteso %s', $path, $expected));
    }
}
