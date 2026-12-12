<?php

declare(strict_types=1);

namespace Istatrestapi\Exception;

/**
 * La risorsa richiesta non esiste o la query non restituisce risultati (HTTP 404, "NoRecordsFound").
 */
final class NotFoundException extends IstatApiException
{
    public static function forUri(string $uri): self
    {
        return new self(\sprintf('Nessun risultato per "%s"', $uri), 404);
    }

    public static function forArtefact(string $type, string $id): self
    {
        return new self(\sprintf('Nessun artefatto "%s" con id "%s" nella risposta', $type, $id), 404);
    }
}
