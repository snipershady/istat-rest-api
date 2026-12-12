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

    public static function unexpected(string $path, string $expected): self
    {
        return new self(\sprintf('Struttura inattesa in "%s": atteso %s', $path, $expected));
    }
}
