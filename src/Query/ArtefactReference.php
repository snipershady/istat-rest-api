<?php

declare(strict_types=1);

namespace Istatrestapi\Query;

use InvalidArgumentException;

/**
 * Riferimento a un artefatto SDMX (agenzia, id, versione).
 */
final readonly class ArtefactReference
{
    public const string LATEST = 'latest';

    private const string ID_PATTERN = '/^[A-Za-z0-9_@$\-]+$/';

    private const string AGENCY_PATTERN = '/^[A-Za-z][A-Za-z0-9_\-]*(\.[A-Za-z][A-Za-z0-9_\-]*)*$/';

    private const string VERSION_PATTERN = '/^(latest|all|\d+(\.\d+){0,2})$/';

    private const string URN_PATTERN = '/=(?<agency>[^:=()]+):(?<id>[^:=()]+)\((?<version>[^()]+)\)/';

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(
        public string $agencyId,
        public string $id,
        public string $version = self::LATEST,
    ) {
        if (1 !== preg_match(self::AGENCY_PATTERN, $agencyId)) {
            throw new InvalidArgumentException(\sprintf('Agency id non valido: "%s"', $agencyId));
        }

        if (1 !== preg_match(self::ID_PATTERN, $id)) {
            throw new InvalidArgumentException(\sprintf('Id artefatto non valido: "%s"', $id));
        }

        if (1 !== preg_match(self::VERSION_PATTERN, $version)) {
            throw new InvalidArgumentException(\sprintf('Versione non valida: "%s"', $version));
        }
    }

    /**
     * Crea il riferimento da un URN SDMX, es.
     * "urn:sdmx:org.sdmx.infomodel.codelist.Codelist=IT1:CL_ITTER107(1.0)".
     *
     * @throws InvalidArgumentException
     */
    public static function fromUrn(string $urn): self
    {
        if (1 !== preg_match(self::URN_PATTERN, $urn, $matches)) {
            throw new InvalidArgumentException(\sprintf('URN SDMX non valido: "%s"', $urn));
        }

        return new self($matches['agency'], $matches['id'], $matches['version']);
    }

    /**
     * Forma "AGENCY,ID[,VERSION]" usata dal parametro flowRef delle query sui dati.
     *
     * La versione "latest" viene omessa: è il default della specifica e ISTAT risponde
     * 400 Bad Request se compare esplicitamente nel flowRef.
     */
    public function toFlowRef(): string
    {
        return self::LATEST === $this->version
            ? \sprintf('%s,%s', $this->agencyId, $this->id)
            : \sprintf('%s,%s,%s', $this->agencyId, $this->id, $this->version);
    }

    /**
     * I componenti sono validati su un alfabeto sicuro per gli URL, quindi non richiedono codifica.
     *
     * Segmenti di path "AGENCY/ID/VERSION" usati dalle query strutturali.
     */
    public function toPath(): string
    {
        return \sprintf('%s/%s/%s', $this->agencyId, $this->id, $this->version);
    }
}
