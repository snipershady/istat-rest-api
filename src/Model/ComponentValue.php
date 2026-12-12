<?php

declare(strict_types=1);

namespace Istatrestapi\Model;

/**
 * Valore di una dimensione o di un attributo in un messaggio dati (codice + etichetta).
 */
final readonly class ComponentValue
{
    public function __construct(
        public string $id,
        public string $name,
    ) {
    }
}
