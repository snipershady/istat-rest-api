# Esempio: comuni italiani in Symfony con Doctrine

Integrazione di `snipershady/istat-rest-api` in un'applicazione **Symfony 8.2** con **Doctrine ORM** per
avere **tutti i comuni italiani**, vigenti e soppressi, con i dati anagrafici completi: codici ISTAT
(attuali e storici), codice catastale, sigla automobilistica, capoluogo, denominazione bilingue,
provincia / città metropolitana, regione, ripartizione, codice NUTS 2024.

Il codice qui sotto è stato eseguito in un progetto Symfony 8.2.1 con Doctrine ORM 3.8, DBAL 4.6 e
DoctrineBundle 3.4 su PHP 8.5, importando i dati reali ISTAT:
- `doctrine:schema:validate` è verde;
- PHPStan (livello 8 con `phpstan/phpstan-doctrine`) non segnala errori;
- l'import ha caricato **9.380 comuni** (7.894 vigenti e 1.486 soppressi), **31.576 codici storici**,
  **113 province** (di cui 3 soppresse) e **21 regioni** (livello NUTS2), in circa 20 secondi e con
  `memory_limit=128M`.

## Indice

1. [Fonti dei dati](#1-fonti-dei-dati)
2. [Installazione](#2-installazione)
3. [Configurazione](#3-configurazione)
4. [Modello dei dati: chiavi e 1FN](#4-modello-dei-dati-chiavi-e-1fn)
5. [Entity](#5-entity)
6. [Lettore dell'elenco comuni](#6-lettore-dellelenco-comuni)
7. [Repository](#7-repository)
8. [Servizio di import](#8-servizio-di-import)
9. [Controller](#9-controller)
10. [Comando console](#10-comando-console)
11. [Database e primo import](#11-database-e-primo-import)
12. [Esempi di risposta](#12-esempi-di-risposta)
13. [Particolarità dei dati da conoscere](#13-particolarità-dei-dati-da-conoscere)

---

## 1. Fonti dei dati

La codelist SDMX ISTAT (`CL_ITTER107`, letta dalla libreria) contiene per ogni comune **solo** codice,
denominazione e provincia, ma include anche i comuni soppressi. I dati anagrafici completi sono
nell'**Elenco dei comuni italiani** ISTAT, un file XLSX ufficiale che contiene solo i comuni vigenti.
L'esempio combina le due fonti.

| Fonte | Cosa fornisce | Come |
|---|---|---|
| Codelist SDMX `CL_ITTER107` | gerarchia comune → provincia → regione → ripartizione; comuni **soppressi** | `$istat->territories()`: 1 richiesta all'API ISTAT |
| Elenco comuni ISTAT (XLSX) | codice catastale, sigla, capoluogo, altra lingua, codici storici, codici regione/UTS, NUTS 2024 | download di `https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.xlsx` |

> **Usa l'XLSX, non il CSV.** Anche `Elenco-comuni-italiani.csv` esiste allo stesso indirizzo, ma è fermo
> a gennaio 2024. Per esempio non contiene le nuove province sarde (Gallura Nord-Est Sardegna, Sulcis
> Iglesiente) e assegna ad Arzachena il vecchio codice `090006` invece di `113004`. L'XLSX, linkato dalla
> pagina ufficiale ISTAT dei codici, era aggiornato al 21/02/2026 al momento della verifica
> (dicembre 2026). I due file hanno colonne diverse: l'XLSX ne ha 27, il CSV 26.

Un comune è **vigente** (`attivo = true`) se è presente nell'XLSX. Tutti i 7.894 comuni dell'XLSX
esistono nella codelist SDMX e le due fonti non sono in conflitto su province e regioni.

## 2. Installazione

```bash
composer require snipershady/istat-rest-api symfony/orm-pack symfony/http-client nyholm/psr7 symfony/clock openspout/openspout
composer require --dev phpstan/phpstan phpstan/phpstan-doctrine   # facoltativo, per l'analisi statica
```

`openspout/openspout` legge l'XLSX in streaming (versione verificata: 5.16).

## 3. Configurazione

`config/packages/istat.yaml` (identico a quello di `EXAMPLE_ATECO.md`):

```yaml
framework:
    http_client:
        scoped_clients:
            # Client dedicato a ISTAT: le risposte SDMX possono richiedere minuti.
            istat.http_client:
                base_uri: 'https://esploradati.istat.it'
                timeout: 600        # inattività massima tra due pacchetti (s)
                max_duration: 900   # durata massima della richiesta (s)

services:
    istat.psr18_client:
        class: Symfony\Component\HttpClient\Psr18Client
        arguments: ['@istat.http_client']

    # Rate limiter ISTAT (5 richieste/minuto per IP). È in memoria: vale per il processo corrente.
    Istatrestapi\Http\RateLimitedHttpClient:
        arguments: ['@istat.psr18_client']

    Istatrestapi\IstatClient:
        arguments:
            $httpClient: '@Istatrestapi\Http\RateLimitedHttpClient'
            # Psr18Client implementa anche RequestFactoryInterface (PSR-17)
            $requestFactory: '@istat.psr18_client'
```

In `config/services.yaml`, sotto `parameters:`:

```yaml
parameters:
    app.istat.elenco_comuni_url: 'https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.xlsx'
```

## 4. Modello dei dati: chiavi e 1FN

```
ripartizione 1──N regione 1──N provincia 1──N comune 1──N comune_codice_storico
```

**Chiavi.** Ogni tabella ha una chiave primaria **surrogata** `id` (autoincrement), come genera
`make:entity`, e tutte le relazioni puntano a `id`. I codici ISTAT (`comune.codice_istat`,
`provincia.codice`, `regione.codice`, `ripartizione.codice`) sono chiavi naturali con vincolo **UNIQUE**:
restano l'identificativo usato dalle rotte e dagli altri sistemi, e l'import li usa per trovare i record
da aggiornare.

**Prima forma normale.** Ogni colonna contiene un solo valore atomico e non ci sono gruppi ripetuti.
L'XLSX ISTAT invece non è normalizzato; queste sono le scelte fatte, verificate sui dati reali:

| Nel file ISTAT | Problema | Nel modello |
|---|---|---|
| 4 colonne di codici storici (107 province 2017-2025, 110 province 2010-2016, ...) | gruppo ripetuto: viola la 1FN | tabella `comune_codice_storico` (`comune_id`, `codifica`, `codice`), UNIQUE (`comune_id`, `codifica`) |
| "Denominazione (Italiana e straniera)": `Bolzano/Bozen` | valore composto da due denominazioni | `denominazione` (`Bolzano`) e `denominazione_altra_lingua` (`Bozen`) atomiche, più `denominazione_ufficiale` (vedi sotto) |
| Codice provincia storico, progressivo, codice numerico | ricavabili dal codice ISTAT (`021` + `008` = `021008`) | non memorizzati: metodi `getCodiceProvinciaStorico()`, `getProgressivo()`, `getCodiceNumerico()` |
| NUTS1, NUTS2, NUTS3 | NUTS1 e NUTS2 sono prefissi del NUTS3 | solo `nuts3`; `getNuts1()` e `getNuts2()` lo troncano |
| Dati di provincia, regione e ripartizione ripetuti su ogni comune | ridondanza | tabelle `provincia`, `regione`, `ripartizione` |

Due scelte meritano una spiegazione:

- **`denominazione_ufficiale`** (es. `Bolzano/Bozen`, `Duino Aurisina-Devin Nabrežina`) è il nome legale del
  comune come pubblicato da ISTAT, ed è un valore unico, non una lista da scomporre: le due parti sono già
  memorizzate separatamente. Non si può ricostruire dalle parti, perché il separatore cambia da comune a
  comune (`/` per 116 comuni, `-` per 8, verificato sui dati reali); per questo è un attributo a sé.
- **`nuts3` resta sul comune** e non sulla provincia: tre province sarde (`ITG26`, `ITG27`, `ITG2A`) hanno
  comuni in due NUTS3 diversi, quindi il NUTS3 dipende dal comune.

`regione.codice_istat` non è UNIQUE per un motivo preciso: per il Trentino-Alto Adige il livello NUTS2
della codelist è la provincia autonoma (`ITD1` Bolzano, `ITD2` Trento), quindi due righe hanno `04`.

## 5. Entity

### Enum `TipologiaUts`

`src/Enum/TipologiaUts.php`. I valori sono quelli della legenda ufficiale dell'elenco comuni:

```php
<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Tipologia di Unità territoriale sovracomunale (legenda ufficiale ISTAT).
 */
enum TipologiaUts: int
{
    case Provincia = 1;
    case ProvinciaAutonoma = 2;
    case CittaMetropolitana = 3;
    case LiberoConsorzio = 4;
    /** Ex province del Friuli-Venezia Giulia: codice mantenuto solo a fini statistici. */
    case UnitaNonAmministrativa = 5;
}
```

### Enum `CodificaStorica`

`src/Enum/CodificaStorica.php`:

```php
<?php

declare(strict_types=1);

namespace App\Enum;

use App\Istat\ElencoComuniData;

/**
 * Codifiche provinciali precedenti in cui un comune ha avuto un codice numerico ISTAT.
 */
enum CodificaStorica: string
{
    case Province107Dal2017 = '107_province_2017_2025';
    case Province110Dal2010 = '110_province_2010_2016';
    case Province107Dal2006 = '107_province_2006_2009';
    case Province103Dal1995 = '103_province_1995_2005';

    /**
     * Codice del comune in questa codifica, secondo l'elenco comuni ISTAT.
     */
    public function codiceIn(ElencoComuniData $data): ?int
    {
        return match ($this) {
            self::Province107Dal2017 => $data->codice2017_2025,
            self::Province110Dal2010 => $data->codice2010_2016,
            self::Province107Dal2006 => $data->codice2006_2009,
            self::Province103Dal1995 => $data->codice1995_2005,
        };
    }
}
```

### `Ripartizione`

`src/Entity/Ripartizione.php`:

```php
<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Ripartizione geografica (NUTS1 ISTAT): Nord-ovest, Nord-est, Centro, Sud, Isole.
 */
#[ORM\Entity]
#[ORM\Table(name: 'ripartizione')]
#[ORM\UniqueConstraint(name: 'uniq_ripartizione_codice', columns: ['codice'])]
#[ORM\UniqueConstraint(name: 'uniq_ripartizione_codice_istat', columns: ['codice_istat'])]
class Ripartizione
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Codice territoriale ISTAT/SDMX, es. "ITC". */
    #[ORM\Column(length: 3)]
    private string $codice;

    #[ORM\Column(length: 50)]
    private string $denominazione;

    /** Codice numerico ISTAT 1-5 (dall'elenco comuni). */
    #[ORM\Column(type: 'smallint', nullable: true)]
    private ?int $codiceIstat = null;

    public function __construct(string $codice, string $denominazione)
    {
        $this->codice = $codice;
        $this->denominazione = $denominazione;
    }

    public function update(string $denominazione, ?int $codiceIstat): void
    {
        $this->denominazione = $denominazione;
        $this->codiceIstat = $codiceIstat ?? $this->codiceIstat;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodice(): string
    {
        return $this->codice;
    }

    public function getDenominazione(): string
    {
        return $this->denominazione;
    }

    public function getCodiceIstat(): ?int
    {
        return $this->codiceIstat;
    }
}
```

### `Regione`

`src/Entity/Regione.php`:

```php
<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Regione (livello NUTS2 della codelist ISTAT CL_ITTER107).
 *
 * Per il Trentino-Alto Adige il livello NUTS2 è la provincia autonoma: "ITD1" (Bolzano) e
 * "ITD2" (Trento) sono due righe distinte, entrambe con codiceIstat "04" (per questo non è UNIQUE).
 */
#[ORM\Entity]
#[ORM\Table(name: 'regione')]
#[ORM\UniqueConstraint(name: 'uniq_regione_codice', columns: ['codice'])]
#[ORM\Index(name: 'idx_regione_codice_istat', columns: ['codice_istat'])]
class Regione
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Codice territoriale ISTAT/SDMX, es. "ITC1". */
    #[ORM\Column(length: 5)]
    private string $codice;

    #[ORM\Column(length: 100)]
    private string $denominazione;

    #[ORM\ManyToOne(targetEntity: Ripartizione::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Ripartizione $ripartizione;

    /** Codice regione ISTAT "01"-"20" (dall'elenco comuni). */
    #[ORM\Column(length: 2, nullable: true)]
    private ?string $codiceIstat = null;

    public function __construct(string $codice, string $denominazione, Ripartizione $ripartizione)
    {
        $this->codice = $codice;
        $this->denominazione = $denominazione;
        $this->ripartizione = $ripartizione;
    }

    public function update(string $denominazione, Ripartizione $ripartizione, ?string $codiceIstat): void
    {
        $this->denominazione = $denominazione;
        $this->ripartizione = $ripartizione;
        $this->codiceIstat = $codiceIstat ?? $this->codiceIstat;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodice(): string
    {
        return $this->codice;
    }

    public function getDenominazione(): string
    {
        return $this->denominazione;
    }

    public function getRipartizione(): Ripartizione
    {
        return $this->ripartizione;
    }

    public function getCodiceIstat(): ?string
    {
        return $this->codiceIstat;
    }
}
```

### `Provincia`

`src/Entity/Provincia.php`:

```php
<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\TipologiaUts;
use App\Istat\ElencoComuniData;
use Doctrine\ORM\Mapping as ORM;

/**
 * Provincia / città metropolitana / unità territoriale sovracomunale (livello NUTS3 di CL_ITTER107),
 * comprese quelle soppresse (attiva = false).
 */
#[ORM\Entity]
#[ORM\Table(name: 'provincia')]
#[ORM\UniqueConstraint(name: 'uniq_provincia_codice', columns: ['codice'])]
#[ORM\Index(name: 'idx_provincia_sigla', columns: ['sigla_automobilistica'])]
class Provincia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Codice territoriale ISTAT/SDMX, es. "ITC11" (Torino) o "IT108" (Monza e della Brianza). */
    #[ORM\Column(length: 5)]
    private string $codice;

    #[ORM\Column(length: 100)]
    private string $denominazione;

    #[ORM\ManyToOne(targetEntity: Regione::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Regione $regione;

    /** Vero se ha almeno un comune nell'elenco comuni vigente. */
    #[ORM\Column]
    private bool $attiva = false;

    /** Codice UTS a fini statistici, es. "201" (Città metropolitana di Torino). */
    #[ORM\Column(length: 3, nullable: true)]
    private ?string $codiceUts = null;

    #[ORM\Column(type: 'smallint', nullable: true, enumType: TipologiaUts::class)]
    private ?TipologiaUts $tipologiaUts = null;

    /** Codice provincia storico a tre cifre, es. "001". */
    #[ORM\Column(length: 3, nullable: true)]
    private ?string $codiceStorico = null;

    /** Non UNIQUE: una sigla può essere riassegnata (es. "OT" di Olbia-Tempio, soppressa, e di Gallura Nord-Est Sardegna). */
    #[ORM\Column(length: 2, nullable: true)]
    private ?string $siglaAutomobilistica = null;

    public function __construct(string $codice, string $denominazione, Regione $regione)
    {
        $this->codice = $codice;
        $this->denominazione = $denominazione;
        $this->regione = $regione;
    }

    /**
     * Dati della codelist SDMX: la provincia è considerata soppressa finché un suo comune
     * vigente non la riattiva con updateFromElenco().
     */
    public function update(string $denominazione, Regione $regione): void
    {
        $this->denominazione = $denominazione;
        $this->regione = $regione;
        $this->attiva = false;
    }

    public function updateFromElenco(ElencoComuniData $data): void
    {
        $this->attiva = true;
        $this->denominazione = $data->denominazioneUts;
        $this->codiceUts = $data->codiceUts;
        $this->tipologiaUts = $data->tipologiaUts;
        $this->codiceStorico = $data->codiceProvinciaStorico;
        $this->siglaAutomobilistica = $data->siglaAutomobilistica;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodice(): string
    {
        return $this->codice;
    }

    public function getDenominazione(): string
    {
        return $this->denominazione;
    }

    public function getRegione(): Regione
    {
        return $this->regione;
    }

    public function isAttiva(): bool
    {
        return $this->attiva;
    }

    public function getCodiceUts(): ?string
    {
        return $this->codiceUts;
    }

    public function getTipologiaUts(): ?TipologiaUts
    {
        return $this->tipologiaUts;
    }

    public function getCodiceStorico(): ?string
    {
        return $this->codiceStorico;
    }

    public function getSiglaAutomobilistica(): ?string
    {
        return $this->siglaAutomobilistica;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $ripartizione = $this->regione->getRipartizione();

        return [
            'id' => $this->id,
            'codice' => $this->codice,
            'denominazione' => $this->denominazione,
            'sigla' => $this->siglaAutomobilistica,
            'attiva' => $this->attiva,
            'codiceUts' => $this->codiceUts,
            'tipologiaUts' => $this->tipologiaUts?->name,
            'codiceStorico' => $this->codiceStorico,
            'regione' => [
                'id' => $this->regione->getId(),
                'codice' => $this->regione->getCodice(),
                'denominazione' => $this->regione->getDenominazione(),
                'codiceIstat' => $this->regione->getCodiceIstat(),
            ],
            'ripartizione' => [
                'id' => $ripartizione->getId(),
                'codice' => $ripartizione->getCodice(),
                'denominazione' => $ripartizione->getDenominazione(),
            ],
        ];
    }
}
```

### `Comune`

`src/Entity/Comune.php`:

```php
<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\CodificaStorica;
use App\Istat\ElencoComuniData;
use App\Repository\ComuneRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Comune italiano, vigente o soppresso.
 *
 * - Dalla codelist SDMX CL_ITTER107 (libreria istat-rest-api): codice, denominazione, provincia,
 *   ordine; comprende anche i comuni soppressi.
 * - Dall'elenco comuni ISTAT (XLSX): i campi nullable, presenti per i comuni vigenti. Quando un comune
 *   viene soppresso conserva gli ultimi valori noti e passa ad attivo = false.
 */
#[ORM\Entity(repositoryClass: ComuneRepository::class)]
#[ORM\Table(name: 'comune')]
#[ORM\UniqueConstraint(name: 'uniq_comune_codice_istat', columns: ['codice_istat'])]
#[ORM\Index(name: 'idx_comune_catastale', columns: ['codice_catastale'])]
#[ORM\Index(name: 'idx_comune_denominazione', columns: ['denominazione'])]
#[ORM\Index(name: 'idx_comune_attivo', columns: ['attivo'])]
class Comune
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Codice ISTAT alfanumerico a 6 cifre, es. "001272" (Torino). */
    #[ORM\Column(length: 6)]
    private string $codiceIstat;

    /** Denominazione in italiano, es. "Bolzano". */
    #[ORM\Column(length: 150)]
    private string $denominazione;

    /** Denominazione nell'altra lingua ufficiale, es. "Bozen" (124 comuni vigenti). */
    #[ORM\Column(length: 150, nullable: true)]
    private ?string $denominazioneAltraLingua = null;

    /**
     * Denominazione ufficiale come pubblicata da ISTAT, es. "Bolzano/Bozen" o
     * "Duino Aurisina-Devin Nabrežina". Non è ricavabile dalle due precedenti
     * (il separatore varia da comune a comune), quindi è un attributo a sé.
     */
    #[ORM\Column(length: 150)]
    private string $denominazioneUfficiale;

    #[ORM\ManyToOne(targetEntity: Provincia::class)]
    #[ORM\JoinColumn(nullable: false)]
    private Provincia $provincia;

    /** Vero se presente nell'elenco comuni vigente. */
    #[ORM\Column]
    private bool $attivo = false;

    #[ORM\Column(nullable: true)]
    private ?bool $capoluogo = null;

    /** Codice catastale (Belfiore) dell'Agenzia delle Entrate, es. "L219". */
    #[ORM\Column(length: 4, nullable: true)]
    private ?string $codiceCatastale = null;

    /**
     * Codice NUTS3 2024 dell'Unione Europea. Dipende dal comune, non dalla provincia: tre
     * province sarde ne hanno più di uno. NUTS1 e NUTS2 ne sono i prefissi (vedi i getter).
     */
    #[ORM\Column(length: 5, nullable: true)]
    private ?string $nuts3 = null;

    /** Ordine di presentazione ISTAT (annotazione ORDER della codelist). */
    #[ORM\Column]
    private int $sortOrder = 0;

    /** @var Collection<int, ComuneCodiceStorico> */
    #[ORM\OneToMany(targetEntity: ComuneCodiceStorico::class, mappedBy: 'comune', cascade: ['persist'], orphanRemoval: true)]
    private Collection $codiciStorici;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private DateTimeImmutable $updatedAt;

    public function __construct(string $codiceIstat, string $denominazione, Provincia $provincia, DateTimeImmutable $updatedAt)
    {
        $this->codiceIstat = $codiceIstat;
        $this->denominazione = $denominazione;
        $this->denominazioneUfficiale = $denominazione;
        $this->provincia = $provincia;
        $this->updatedAt = $updatedAt;
        $this->codiciStorici = new ArrayCollection();
    }

    /**
     * @param string                $denominazioneSdmx denominazione della codelist SDMX (usata se il comune non è vigente)
     * @param ElencoComuniData|null $elenco            riga dell'elenco comuni; null = comune soppresso
     */
    public function update(string $denominazioneSdmx, Provincia $provincia, int $sortOrder, ?ElencoComuniData $elenco, DateTimeImmutable $updatedAt): void
    {
        $this->provincia = $provincia;
        $this->sortOrder = $sortOrder;
        $this->updatedAt = $updatedAt;
        $this->attivo = null !== $elenco;
        if (null === $elenco) {
            // Soppresso: si conservano gli ultimi dati anagrafici noti.
            if (null === $this->codiceCatastale) {
                $this->denominazione = $denominazioneSdmx;
                $this->denominazioneUfficiale = $denominazioneSdmx;
            }

            return;
        }

        $this->denominazione = $elenco->denominazioneItaliana;
        $this->denominazioneAltraLingua = $elenco->denominazioneAltraLingua;
        $this->denominazioneUfficiale = $elenco->denominazione;
        $this->capoluogo = $elenco->capoluogo;
        $this->codiceCatastale = $elenco->codiceCatastale;
        $this->nuts3 = '' === $elenco->nuts3 ? null : $elenco->nuts3;
        $this->syncCodiciStorici($elenco);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodiceIstat(): string
    {
        return $this->codiceIstat;
    }

    /** Prime tre cifre del codice ISTAT: codice della provincia al momento dell'istituzione. */
    public function getCodiceProvinciaStorico(): string
    {
        return substr($this->codiceIstat, 0, 3);
    }

    /** Ultime tre cifre del codice ISTAT. */
    public function getProgressivo(): string
    {
        return substr($this->codiceIstat, 3, 3);
    }

    /** Codice ISTAT in formato numerico, es. 1272. */
    public function getCodiceNumerico(): int
    {
        return (int) $this->codiceIstat;
    }

    public function getDenominazione(): string
    {
        return $this->denominazione;
    }

    public function getDenominazioneAltraLingua(): ?string
    {
        return $this->denominazioneAltraLingua;
    }

    public function getDenominazioneUfficiale(): string
    {
        return $this->denominazioneUfficiale;
    }

    public function getProvincia(): Provincia
    {
        return $this->provincia;
    }

    public function isAttivo(): bool
    {
        return $this->attivo;
    }

    public function isCapoluogo(): ?bool
    {
        return $this->capoluogo;
    }

    public function getCodiceCatastale(): ?string
    {
        return $this->codiceCatastale;
    }

    public function getNuts3(): ?string
    {
        return $this->nuts3;
    }

    public function getNuts2(): ?string
    {
        return null === $this->nuts3 ? null : substr($this->nuts3, 0, 4);
    }

    public function getNuts1(): ?string
    {
        return null === $this->nuts3 ? null : substr($this->nuts3, 0, 3);
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    /**
     * @return Collection<int, ComuneCodiceStorico>
     */
    public function getCodiciStorici(): Collection
    {
        return $this->codiciStorici;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * @param bool $dettaglio include i codici storici (una query in più per comune: evitarlo negli elenchi)
     *
     * @return array<string, mixed>
     */
    public function toArray(bool $dettaglio = false): array
    {
        $data = [
            'id' => $this->id,
            'codiceIstat' => $this->codiceIstat,
            'codiceProvinciaStorico' => $this->getCodiceProvinciaStorico(),
            'progressivo' => $this->getProgressivo(),
            'codiceNumerico' => $this->getCodiceNumerico(),
            'denominazione' => $this->denominazione,
            'denominazioneAltraLingua' => $this->denominazioneAltraLingua,
            'denominazioneUfficiale' => $this->denominazioneUfficiale,
            'attivo' => $this->attivo,
            'capoluogo' => $this->capoluogo,
            'codiceCatastale' => $this->codiceCatastale,
            'nuts' => ['nuts1' => $this->getNuts1(), 'nuts2' => $this->getNuts2(), 'nuts3' => $this->nuts3],
            'provincia' => $this->provincia->toArray(),
        ];
        if ($dettaglio) {
            $data['codiciStorici'] = array_map(
                static fn (ComuneCodiceStorico $storico): array => ['codifica' => $storico->getCodifica()->value, 'codice' => $storico->getCodice()],
                $this->codiciStorici->getValues(),
            );
        }

        return $data;
    }

    private function syncCodiciStorici(ElencoComuniData $elenco): void
    {
        $attesi = [];
        foreach (CodificaStorica::cases() as $codifica) {
            $codice = $codifica->codiceIn($elenco);
            if (null !== $codice) {
                $attesi[$codifica->value] = $codice;
            }
        }

        foreach ($this->codiciStorici as $storico) {
            $codifica = $storico->getCodifica()->value;
            if (isset($attesi[$codifica])) {
                $storico->setCodice($attesi[$codifica]);
                unset($attesi[$codifica]);
            } else {
                $this->codiciStorici->removeElement($storico);
            }
        }

        foreach ($attesi as $codifica => $codice) {
            $this->codiciStorici->add(new ComuneCodiceStorico($this, CodificaStorica::from($codifica), $codice));
        }
    }
}
```

### `ComuneCodiceStorico`

`src/Entity/ComuneCodiceStorico.php`:

```php
<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\CodificaStorica;
use Doctrine\ORM\Mapping as ORM;

/**
 * Codice numerico di un comune in una codifica provinciale precedente.
 *
 * Tabella separata (e non quattro colonne su "comune") per rispettare la 1FN:
 * una riga per ogni coppia comune/codifica.
 */
#[ORM\Entity]
#[ORM\Table(name: 'comune_codice_storico')]
#[ORM\UniqueConstraint(name: 'uniq_comune_codifica', columns: ['comune_id', 'codifica'])]
#[ORM\Index(name: 'idx_codice_storico', columns: ['codifica', 'codice'])]
class ComuneCodiceStorico
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Comune::class, inversedBy: 'codiciStorici')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Comune $comune;

    #[ORM\Column(length: 32, enumType: CodificaStorica::class)]
    private CodificaStorica $codifica;

    /** Codice in formato numerico, es. 90006. */
    #[ORM\Column]
    private int $codice;

    public function __construct(Comune $comune, CodificaStorica $codifica, int $codice)
    {
        $this->comune = $comune;
        $this->codifica = $codifica;
        $this->codice = $codice;
    }

    public function setCodice(int $codice): void
    {
        $this->codice = $codice;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getComune(): Comune
    {
        return $this->comune;
    }

    public function getCodifica(): CodificaStorica
    {
        return $this->codifica;
    }

    public function getCodice(): int
    {
        return $this->codice;
    }
}
```

### Campi e fonte

| Entity.campo | Colonna / tipo | Esempio (Bolzano) | Fonte |
|---|---|---|---|
| `Comune.id` | `id` PK autoincrement | `831` | database |
| `Comune.codiceIstat` | `codice_istat VARCHAR(6)` **UNIQUE** | `021008` | SDMX |
| `Comune.denominazione` | `VARCHAR(150)` | `Bolzano` | XLSX (SDMX per i soppressi) |
| `Comune.denominazioneAltraLingua` | `VARCHAR(150)` | `Bozen` | XLSX |
| `Comune.denominazioneUfficiale` | `VARCHAR(150)` | `Bolzano/Bozen` | XLSX (SDMX per i soppressi) |
| `Comune.provincia` | `provincia_id` FK | | SDMX |
| `Comune.attivo` | `BOOLEAN` | `true` | presenza nell'XLSX |
| `Comune.capoluogo` | `BOOLEAN` | `true` | XLSX |
| `Comune.codiceCatastale` | `VARCHAR(4)` | `A952` | XLSX (Agenzia delle Entrate; "N.d." diventa `NULL`) |
| `Comune.nuts3` | `VARCHAR(5)` | `ITH10` | XLSX (NUTS 2024) |
| `Comune.sortOrder` | `INTEGER` | | SDMX (annotazione `ORDER`) |
| `Comune.codiciStorici` | `OneToMany` | 4 righe | XLSX |
| `ComuneCodiceStorico.codifica` / `codice` | `VARCHAR(32)` / `INTEGER` | `107_province_2017_2025` / `21008` | XLSX |
| `Provincia.codice` | `VARCHAR(5)` **UNIQUE** | `ITD10` | SDMX |
| `Provincia.denominazione` | `VARCHAR(100)` | `Bolzano/Bozen` | XLSX (SDMX per le soppresse) |
| `Provincia.attiva` | `BOOLEAN` | `true` | almeno un comune vigente |
| `Provincia.siglaAutomobilistica` | `VARCHAR(2)` | `BZ` | XLSX |
| `Provincia.codiceUts` / `codiceStorico` | `VARCHAR(3)` | `021` / `021` | XLSX |
| `Provincia.tipologiaUts` | `SMALLINT` (enum) | `ProvinciaAutonoma` | XLSX |
| `Regione.codice` / `codiceIstat` | `VARCHAR(5)` **UNIQUE** / `VARCHAR(2)` | `ITD1` / `04` | SDMX / XLSX |
| `Ripartizione.codice` / `codiceIstat` | `VARCHAR(3)` **UNIQUE** / `SMALLINT` **UNIQUE** | `ITD` / `2` | SDMX / XLSX |
| *calcolati* | `getCodiceProvinciaStorico()`, `getProgressivo()`, `getCodiceNumerico()`, `getNuts1()`, `getNuts2()` | `021`, `008`, `21008`, `ITH`, `ITH1` | dal codice ISTAT / NUTS3 |

Un comune **soppresso** passa ad `attivo = false` e **conserva** gli ultimi dati anagrafici noti
(codice catastale, codici storici...): la storia non si perde.

SQL generato (SQLite):

```sql
CREATE TABLE comune_codice_storico (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, codifica VARCHAR(32) NOT NULL, codice INTEGER NOT NULL, comune_id INTEGER NOT NULL, CONSTRAINT FK_EA39F13E885878B0 FOREIGN KEY (comune_id) REFERENCES comune (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE);
CREATE INDEX idx_codice_storico ON comune_codice_storico (codifica, codice);
CREATE UNIQUE INDEX uniq_comune_codifica ON comune_codice_storico (comune_id, codifica);
CREATE INDEX IDX_EA39F13E885878B0 ON comune_codice_storico (comune_id);
CREATE TABLE comune (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, codice_istat VARCHAR(6) NOT NULL, denominazione VARCHAR(150) NOT NULL, denominazione_altra_lingua VARCHAR(150) DEFAULT NULL, denominazione_ufficiale VARCHAR(150) NOT NULL, attivo BOOLEAN NOT NULL, capoluogo BOOLEAN DEFAULT NULL, codice_catastale VARCHAR(4) DEFAULT NULL, nuts3 VARCHAR(5) DEFAULT NULL, sort_order INTEGER NOT NULL, updated_at DATETIME NOT NULL, provincia_id INTEGER NOT NULL, CONSTRAINT FK_79106A504E7121AF FOREIGN KEY (provincia_id) REFERENCES provincia (id) NOT DEFERRABLE INITIALLY IMMEDIATE);
CREATE INDEX idx_comune_catastale ON comune (codice_catastale);
CREATE INDEX idx_comune_denominazione ON comune (denominazione);
CREATE INDEX idx_comune_attivo ON comune (attivo);
CREATE UNIQUE INDEX uniq_comune_codice_istat ON comune (codice_istat);
CREATE INDEX IDX_79106A504E7121AF ON comune (provincia_id);
CREATE TABLE provincia (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, codice VARCHAR(5) NOT NULL, denominazione VARCHAR(100) NOT NULL, attiva BOOLEAN NOT NULL, codice_uts VARCHAR(3) DEFAULT NULL, tipologia_uts SMALLINT DEFAULT NULL, codice_storico VARCHAR(3) DEFAULT NULL, sigla_automobilistica VARCHAR(2) DEFAULT NULL, regione_id INTEGER NOT NULL, CONSTRAINT FK_D39AF213899A361C FOREIGN KEY (regione_id) REFERENCES regione (id) NOT DEFERRABLE INITIALLY IMMEDIATE);
CREATE INDEX idx_provincia_sigla ON provincia (sigla_automobilistica);
CREATE UNIQUE INDEX uniq_provincia_codice ON provincia (codice);
CREATE INDEX IDX_D39AF213899A361C ON provincia (regione_id);
CREATE TABLE regione (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, codice VARCHAR(5) NOT NULL, denominazione VARCHAR(100) NOT NULL, codice_istat VARCHAR(2) DEFAULT NULL, ripartizione_id INTEGER NOT NULL, CONSTRAINT FK_56B3CCA2924B56A1 FOREIGN KEY (ripartizione_id) REFERENCES ripartizione (id) NOT DEFERRABLE INITIALLY IMMEDIATE);
CREATE INDEX idx_regione_codice_istat ON regione (codice_istat);
CREATE UNIQUE INDEX uniq_regione_codice ON regione (codice);
CREATE INDEX IDX_56B3CCA2924B56A1 ON regione (ripartizione_id);
CREATE TABLE ripartizione (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, codice VARCHAR(3) NOT NULL, denominazione VARCHAR(50) NOT NULL, codice_istat SMALLINT DEFAULT NULL);
CREATE UNIQUE INDEX uniq_ripartizione_codice ON ripartizione (codice);
CREATE UNIQUE INDEX uniq_ripartizione_codice_istat ON ripartizione (codice_istat);
```

## 6. Lettore dell'elenco comuni

`src/Istat/ElencoComuniData.php` (una riga dell'XLSX, così com'è nel file: è un oggetto di trasporto,
non un'entity, quindi riporta tutte le colonne):

```php
<?php

declare(strict_types=1);

namespace App\Istat;

use App\Enum\TipologiaUts;

/**
 * Una riga dell'"Elenco dei comuni italiani" ISTAT (file XLSX ufficiale).
 */
final readonly class ElencoComuniData
{
    public function __construct(
        public string $codiceRegione,
        public string $codiceUts,
        public string $codiceProvinciaStorico,
        public string $progressivo,
        public string $codiceIstat,
        public string $denominazione,
        public string $denominazioneItaliana,
        public ?string $denominazioneAltraLingua,
        public int $codiceRipartizione,
        public string $denominazioneUts,
        public ?TipologiaUts $tipologiaUts,
        public bool $capoluogo,
        public string $siglaAutomobilistica,
        public int $codiceNumerico,
        public ?int $codice2017_2025,
        public ?int $codice2010_2016,
        public ?int $codice2006_2009,
        public ?int $codice1995_2005,
        public ?string $codiceCatastale,
        public string $nuts1,
        public string $nuts2,
        public string $nuts3,
    ) {
    }
}
```

`src/Istat/ElencoComuniReader.php` scarica il file in un file temporaneo e lo legge in streaming.
Se ISTAT cambia le colonne, si ferma con un errore esplicito invece di importare dati spostati.

```php
<?php

declare(strict_types=1);

namespace App\Istat;

use App\Enum\TipologiaUts;
use OpenSpout\Reader\XLSX\Reader;
use RuntimeException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Scarica e legge l'"Elenco dei comuni italiani" ISTAT (XLSX, primo foglio "CODICI al ...").
 *
 * Fornisce i dati che la codelist SDMX non contiene: codice catastale, sigla automobilistica,
 * capoluogo, denominazione in altra lingua, codici storici e NUTS 2024. Contiene solo i comuni vigenti.
 */
final readonly class ElencoComuniReader
{
    public const string DEFAULT_URL = 'https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.xlsx';

    private const int EXPECTED_COLUMNS = 27;

    public function __construct(
        private HttpClientInterface $httpClient,
        #[Autowire(param: 'app.istat.elenco_comuni_url')]
        private string $url = self::DEFAULT_URL,
    ) {
    }

    /**
     * @return array<string, ElencoComuniData> per codice ISTAT del comune
     */
    public function read(): array
    {
        $file = tempnam(sys_get_temp_dir(), 'istat_comuni_');
        if (false === $file) {
            throw new RuntimeException('Impossibile creare il file temporaneo');
        }

        try {
            $handle = fopen($file, 'w') ?: throw new RuntimeException('Impossibile scrivere '.$file);
            foreach ($this->httpClient->stream($this->httpClient->request('GET', $this->url, ['timeout' => 120])) as $chunk) {
                fwrite($handle, $chunk->getContent());
            }
            fclose($handle);

            return $this->parse($file);
        } finally {
            @unlink($file);
        }
    }

    /**
     * @return array<string, ElencoComuniData>
     */
    public function parse(string $xlsxPath): array
    {
        $reader = new Reader();
        $reader->open($xlsxPath);
        $rows = [];
        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $header = true;
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = array_values(array_map($this->cellToString(...), $row->toArray()));
                    if ($header) {
                        $this->assertHeader($cells);
                        $header = false;

                        continue;
                    }

                    if (\count($cells) < self::EXPECTED_COLUMNS || 1 !== preg_match('/^\d{6}$/', $cells[4])) {
                        continue;
                    }

                    $rows[$cells[4]] = $this->toData($cells);
                }

                break; // solo il primo foglio contiene i codici
            }
        } finally {
            $reader->close();
        }

        return $rows;
    }

    private function cellToString(mixed $value): string
    {
        return match (true) {
            \is_string($value), \is_int($value), \is_float($value) => trim((string) $value),
            \is_bool($value) => $value ? '1' : '0',
            $value instanceof \DateTimeInterface => $value->format('Y-m-d'),
            default => '',
        };
    }

    /**
     * @param list<string> $cells
     */
    private function assertHeader(array $cells): void
    {
        if (\count($cells) < self::EXPECTED_COLUMNS || !str_contains($cells[4], 'Codice Comune formato alfanumerico')) {
            throw new RuntimeException('Formato dell\'elenco comuni ISTAT non riconosciuto: le colonne sono cambiate');
        }
    }

    /**
     * @param list<string> $c
     */
    private function toData(array $c): ElencoComuniData
    {
        $nullable = static fn (string $value): ?string => '' === $value || 'N.d.' === $value ? null : $value;
        $int = static fn (string $value): ?int => '' === $value ? null : (int) $value;

        return new ElencoComuniData(
            codiceRegione: $c[0],
            codiceUts: $c[1],
            codiceProvinciaStorico: $c[2],
            progressivo: $c[3],
            codiceIstat: $c[4],
            denominazione: $c[5],
            denominazioneItaliana: $c[6],
            denominazioneAltraLingua: $nullable($c[7]),
            codiceRipartizione: (int) $c[8],
            denominazioneUts: $c[11],
            tipologiaUts: TipologiaUts::tryFrom((int) $c[12]),
            capoluogo: '1' === $c[13],
            siglaAutomobilistica: $c[14],
            codiceNumerico: (int) $c[15],
            codice2017_2025: $int($c[16]),
            codice2010_2016: $int($c[17]),
            codice2006_2009: $int($c[18]),
            codice1995_2005: $int($c[19]),
            codiceCatastale: $nullable($c[20]),
            nuts1: $c[24],
            nuts2: $c[25],
            nuts3: $c[26],
        );
    }
}
```

## 7. Repository

`src/Repository/ComuneRepository.php`:

```php
<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Comune;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comune>
 */
class ComuneRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comune::class);
    }

    /**
     * @param string|null $provincia codice territoriale ("ITC11") o sigla ("TO")
     * @param string|null $regione   codice territoriale ("ITC1") o codice ISTAT ("01")
     *
     * @return list<Comune>
     */
    public function search(?string $provincia, ?string $regione, ?bool $attivi, ?string $text, int $limit, int $offset): array
    {
        $qb = $this->createQueryBuilder('c')
            ->addSelect('p', 'r', 'rip')
            ->join('c.provincia', 'p')
            ->join('p.regione', 'r')
            ->join('r.ripartizione', 'rip')
            ->orderBy('c.denominazione', 'ASC')
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        if (null !== $provincia) {
            $qb->andWhere('p.codice = :provincia OR p.siglaAutomobilistica = :provincia')->setParameter('provincia', strtoupper($provincia));
        }

        if (null !== $regione) {
            $qb->andWhere('r.codice = :regione OR r.codiceIstat = :regione')->setParameter('regione', strtoupper($regione));
        }

        if (null !== $attivi) {
            $qb->andWhere('c.attivo = :attivi')->setParameter('attivi', $attivi);
        }

        if (null !== $text && '' !== trim($text)) {
            $qb->andWhere('LOWER(c.denominazione) LIKE :text')->setParameter('text', '%'.mb_strtolower(trim($text)).'%');
        }

        /** @var list<Comune> */
        return $qb->getQuery()->getResult();
    }

    public function findOneByCodiceIstat(string $codiceIstat): ?Comune
    {
        return $this->findOneBy(['codiceIstat' => $codiceIstat]);
    }

    public function findOneByCodiceCatastale(string $codice): ?Comune
    {
        // Un comune soppresso conserva l'ultimo codice catastale noto: si privilegia quello vigente.
        return $this->findOneBy(['codiceCatastale' => strtoupper($codice)], ['attivo' => 'DESC']);
    }
}
```

## 8. Servizio di import

`src/Istat/ComuniImporter.php` lavora in due fasi:
1. crea o aggiorna la gerarchia territoriale (ripartizioni, regioni, province), poche centinaia di righe;
2. elabora i comuni **a blocchi di 500**, con `flush()` e `clear()` dopo ogni blocco e riferimenti alle
   province tramite `getReference()`, così la memoria resta costante nonostante le circa 40.000 entity
   (comuni e codici storici).

Fa **1 richiesta all'API ISTAT** più il download dell'XLSX (circa 1,2 MB). I record esistenti si trovano
per codice ISTAT (chiave naturale), quindi l'import è ripetibile.

```php
<?php

declare(strict_types=1);

namespace App\Istat;

use App\Entity\Comune;
use App\Entity\Provincia;
use App\Entity\Regione;
use App\Entity\Ripartizione;
use Doctrine\ORM\EntityManagerInterface;
use Istatrestapi\Classification\Territories;
use Istatrestapi\Classification\TerritoryLevel;
use Istatrestapi\Exception\IstatApiException;
use Istatrestapi\IstatClient;
use Istatrestapi\Model\Code;
use LogicException;
use Psr\Clock\ClockInterface;

/**
 * Sincronizza ripartizioni, regioni, province e comuni (vigenti e soppressi).
 *
 * Fonti: codelist SDMX CL_ITTER107 (1 richiesta all'API ISTAT) per la gerarchia completa,
 * elenco comuni ISTAT (XLSX) per i dati anagrafici dei comuni vigenti.
 *
 * Due fasi: prima la gerarchia territoriale (poche centinaia di righe), poi i comuni a blocchi
 * con flush() + clear(), così la memoria resta costante (circa 40.000 entity con i codici storici).
 */
final readonly class ComuniImporter
{
    private const int BATCH_SIZE = 500;

    public function __construct(
        private IstatClient $istat,
        private ElencoComuniReader $elenco,
        private EntityManagerInterface $em,
        private ClockInterface $clock,
    ) {
    }

    /**
     * @return array{comuni: int, attivi: int, soppressi: int, province: int, regioni: int, saltati: list<string>}
     *
     * @throws IstatApiException
     */
    public function import(): array
    {
        $territories = $this->istat->territories();
        $vigenti = $this->elenco->read();

        [$provinceIds, $regioni] = $this->importGerarchia($territories, $vigenti);

        $now = $this->clock->now();
        $comuni = 0;
        $attivi = 0;
        $saltati = [];
        foreach (array_chunk($territories->municipalities(), self::BATCH_SIZE) as $batch) {
            $esistenti = $this->comuniEsistenti(array_map(static fn (Code $code): string => $code->id, $batch));
            foreach ($batch as $code) {
                $provinciaId = null === $code->parentId ? null : ($provinceIds[$code->parentId] ?? null);
                if (null === $provinciaId) {
                    $saltati[] = $code->id;

                    continue;
                }

                $provincia = $this->em->getReference(Provincia::class, $provinciaId)
                    ?? throw new LogicException(\sprintf('Provincia %d non trovata', $provinciaId));
                $comune = $esistenti[$code->id] ?? null;
                if (null === $comune) {
                    $comune = new Comune($code->id, $code->name, $provincia, $now);
                    $this->em->persist($comune);
                }

                $data = $vigenti[$code->id] ?? null;
                $comune->update($code->name, $provincia, (int) ($code->annotation('ORDER')->text ?? 0), $data, $now);
                ++$comuni;
                if (null !== $data) {
                    ++$attivi;
                }
            }

            $this->em->flush();
            $this->em->clear();
        }

        return [
            'comuni' => $comuni,
            'attivi' => $attivi,
            'soppressi' => $comuni - $attivi,
            'province' => \count($provinceIds),
            'regioni' => $regioni,
            'saltati' => $saltati,
        ];
    }

    /**
     * Crea o aggiorna ripartizioni, regioni e province usate dai comuni.
     *
     * @param array<string, ElencoComuniData> $vigenti
     *
     * @return array{array<string, int>, int} id delle province per codice, numero di regioni
     */
    private function importGerarchia(Territories $territories, array $vigenti): array
    {
        /** @var array<string, Ripartizione> $ripartizioni */
        $ripartizioni = $this->indexed(Ripartizione::class);
        /** @var array<string, Regione> $regioni */
        $regioni = $this->indexed(Regione::class);
        /** @var array<string, Provincia> $province */
        $province = $this->indexed(Provincia::class);

        // Una riga dell'elenco per ogni provincia che ha almeno un comune vigente.
        $elencoPerProvincia = [];
        foreach ($territories->municipalities() as $code) {
            if (null !== $code->parentId && isset($vigenti[$code->id])) {
                $elencoPerProvincia[$code->parentId] ??= $vigenti[$code->id];
            }
        }

        $usate = [];
        foreach ($territories->municipalities() as $code) {
            $codiceProvincia = $code->parentId;
            if (null === $codiceProvincia || isset($usate[$codiceProvincia])) {
                continue;
            }

            $sdmxProvincia = $territories->find($codiceProvincia);
            $sdmxRegione = $territories->ancestorOf($codiceProvincia, TerritoryLevel::Region);
            $sdmxRipartizione = null === $sdmxRegione ? null : $territories->ancestorOf($sdmxRegione->id, TerritoryLevel::Area);
            if (null === $sdmxProvincia || null === $sdmxRegione || null === $sdmxRipartizione) {
                continue; // i comuni di questa provincia verranno segnalati come saltati
            }

            $data = $elencoPerProvincia[$codiceProvincia] ?? null;

            $ripartizione = $ripartizioni[$sdmxRipartizione->id] ??= $this->persisted(new Ripartizione($sdmxRipartizione->id, $sdmxRipartizione->name));
            $ripartizione->update($sdmxRipartizione->name, $data?->codiceRipartizione);

            $regione = $regioni[$sdmxRegione->id] ??= $this->persisted(new Regione($sdmxRegione->id, $sdmxRegione->name, $ripartizione));
            $regione->update($sdmxRegione->name, $ripartizione, $data?->codiceRegione);

            $provincia = $province[$codiceProvincia] ??= $this->persisted(new Provincia($codiceProvincia, $sdmxProvincia->name, $regione));
            $provincia->update($sdmxProvincia->name, $regione);
            if (null !== $data) {
                $provincia->updateFromElenco($data);
            }

            $usate[$codiceProvincia] = $provincia;
        }

        $this->em->flush();
        $ids = array_map(static fn (Provincia $provincia): int => (int) $provincia->getId(), $usate);
        $numeroRegioni = \count(array_unique(array_map(static fn (Provincia $provincia): string => $provincia->getRegione()->getCodice(), $usate)));
        $this->em->clear();

        return [$ids, $numeroRegioni];
    }

    /**
     * @param list<string> $codici
     *
     * @return array<string, Comune> per codice ISTAT, con i codici storici già caricati
     */
    private function comuniEsistenti(array $codici): array
    {
        /** @var array<string, Comune> */
        return $this->em->createQueryBuilder()
            ->select('c', 's')
            ->from(Comune::class, 'c', 'c.codiceIstat')
            ->leftJoin('c.codiciStorici', 's')
            ->where('c.codiceIstat IN (:codici)')
            ->setParameter('codici', $codici)
            ->getQuery()
            ->getResult();
    }

    /**
     * @template T of object
     *
     * @param T $entity
     *
     * @return T
     */
    private function persisted(object $entity): object
    {
        $this->em->persist($entity);

        return $entity;
    }

    /**
     * @param class-string<Ripartizione|Regione|Provincia> $class
     *
     * @return array<string, Ripartizione|Regione|Provincia> per codice territoriale
     */
    private function indexed(string $class): array
    {
        /** @var array<string, Ripartizione|Regione|Provincia> */
        return $this->em->createQueryBuilder()->select('e')->from($class, 'e', 'e.codice')->getQuery()->getResult();
    }
}
```

## 9. Controller

`src/Controller/ComuniController.php`:

```php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Comune;
use App\Entity\Provincia;
use App\Istat\ComuniImporter;
use App\Repository\ComuneRepository;
use Doctrine\ORM\EntityManagerInterface;
use Istatrestapi\Exception\IstatApiException;
use Istatrestapi\IstatClient;
use Istatrestapi\Model\Code;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

#[Route('/api/comuni', name: 'comuni_')]
final class ComuniController extends AbstractController
{
    /**
     * Tutti i comuni (vigenti e soppressi) dalla codelist SDMX ISTAT, con cache di 7 giorni.
     * Solo codice, denominazione e provincia: i dati anagrafici completi sono nel database.
     */
    #[Route('/istat', name: 'istat', methods: ['GET'])]
    public function fromIstat(IstatClient $istat, CacheInterface $cache): JsonResponse
    {
        try {
            $comuni = $cache->get('istat.comuni', static function (ItemInterface $item) use ($istat): array {
                $item->expiresAfter(7 * 86400);
                $territories = $istat->territories();

                return array_map(
                    static fn (Code $comune): array => [
                        'codiceIstat' => $comune->id,
                        'denominazione' => $comune->name,
                        'provincia' => $comune->parentId,
                        'denominazioneProvincia' => null === $comune->parentId ? null : $territories->find($comune->parentId)?->name,
                    ],
                    $territories->municipalities(),
                );
            });
        } catch (IstatApiException $e) {
            return $this->json(['error' => 'Servizio ISTAT non disponibile', 'detail' => $e->getMessage()], Response::HTTP_BAD_GATEWAY);
        }

        return $this->json($comuni);
    }

    /**
     * Comuni dal database: ?provincia=TO|ITC11 &regione=01|ITC1 &attivi=1|0 &q=tor &limit=100 &offset=0
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request, ComuneRepository $repository): JsonResponse
    {
        $attivi = $request->query->has('attivi') ? $request->query->getBoolean('attivi') : null;
        $comuni = $repository->search(
            $request->query->getString('provincia') ?: null,
            $request->query->getString('regione') ?: null,
            $attivi,
            $request->query->getString('q') ?: null,
            min(1000, max(1, $request->query->getInt('limit', 100))),
            max(0, $request->query->getInt('offset')),
        );

        return $this->json(array_map(static fn (Comune $comune): array => $comune->toArray(), $comuni));
    }

    /**
     * Province (comprese le soppresse con ?attive=0).
     */
    #[Route('/province', name: 'province', methods: ['GET'])]
    public function province(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $criteria = $request->query->has('attive') ? ['attiva' => $request->query->getBoolean('attive')] : [];
        $province = $em->getRepository(Provincia::class)->findBy($criteria, ['denominazione' => 'ASC']);

        return $this->json(array_map(static fn (Provincia $provincia): array => $provincia->toArray(), $province));
    }

    #[Route('/catastale/{codice}', name: 'catastale', requirements: ['codice' => '[A-Za-z]\d{3}'], methods: ['GET'])]
    public function byCodiceCatastale(string $codice, ComuneRepository $repository): JsonResponse
    {
        $comune = $repository->findOneByCodiceCatastale($codice)
            ?? throw new NotFoundHttpException(\sprintf('Nessun comune con codice catastale "%s"', $codice));

        return $this->json($comune->toArray(dettaglio: true));
    }

    #[Route('/{codiceIstat}', name: 'show', requirements: ['codiceIstat' => '\d{6}'], methods: ['GET'])]
    public function show(string $codiceIstat, ComuneRepository $repository): JsonResponse
    {
        $comune = $repository->findOneByCodiceIstat($codiceIstat)
            ?? throw new NotFoundHttpException(\sprintf('Nessun comune con codice ISTAT "%s"', $codiceIstat));

        return $this->json($comune->toArray(dettaglio: true));
    }

    /**
     * Sincronizza il database con ISTAT. Proteggere la rotta (es. #[IsGranted('ROLE_ADMIN')]).
     */
    #[Route('/import', name: 'import', methods: ['POST'])]
    public function import(ComuniImporter $importer): JsonResponse
    {
        try {
            return $this->json($importer->import());
        } catch (IstatApiException $e) {
            return $this->json(['error' => 'Servizio ISTAT non disponibile', 'detail' => $e->getMessage()], Response::HTTP_BAD_GATEWAY);
        }
    }
}
```

| Metodo | Rotta | Fonte | Descrizione |
|---|---|---|---|
| `GET` | `/api/comuni/istat` | ISTAT + cache 7 giorni | tutti i 9.380 comuni SDMX: codice, nome, provincia (6,4 s la prima volta, 9 ms dalla cache) |
| `GET` | `/api/comuni` | database | `?provincia=TO` o `ITC11`, `?regione=01` o `ITC1`, `?attivi=1`/`0`, `?q=tor`, `?limit=` (max 1000), `?offset=` |
| `GET` | `/api/comuni/{codiceIstat}` | database | scheda completa con codici storici, es. `/api/comuni/001272` |
| `GET` | `/api/comuni/catastale/{codice}` | database | ricerca per codice catastale, es. `/api/comuni/catastale/L219` (maiuscole o minuscole) |
| `GET` | `/api/comuni/province` | database | province; `?attive=0` per quelle soppresse |
| `POST` | `/api/comuni/import` | ISTAT → database | sincronizzazione; **da proteggere** e meglio sostituire con il comando (vedi §11) |

Le rotte usano il **codice ISTAT** (o il codice catastale), non l'`id`: è l'identificativo che conoscono
gli utenti e gli altri sistemi. L'`id` è comunque incluso nelle risposte. Negli elenchi i codici storici
non sono inclusi, per evitare una query in più per ogni comune; sono presenti nella scheda del singolo comune.

## 10. Comando console

`src/Command/ImportComuniCommand.php`:

```php
<?php

declare(strict_types=1);

namespace App\Command;

use App\Istat\ComuniImporter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:istat:import-comuni', description: 'Importa ripartizioni, regioni, province e comuni da ISTAT')]
final readonly class ImportComuniCommand
{
    public function __construct(
        private ComuniImporter $importer,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $r = $this->importer->import();
        $io->success(\sprintf(
            'Comuni: %d (%d vigenti, %d soppressi). Province: %d. Regioni: %d.',
            $r['comuni'],
            $r['attivi'],
            $r['soppressi'],
            $r['province'],
            $r['regioni'],
        ));
        if ([] !== $r['saltati']) {
            $io->warning('Comuni senza gerarchia completa, non importati: '.implode(', ', $r['saltati']));
        }

        return Command::SUCCESS;
    }
}
```

## 11. Database e primo import

```bash
php bin/console make:migration            # oppure doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
php bin/console doctrine:schema:validate
php bin/console app:istat:import-comuni --no-debug
```

Output reale:

```
 [OK] Comuni: 9380 (7894 vigenti, 1486 soppressi). Province: 113. Regioni: 21.
```

**Esegui l'import con `--no-debug`** (o con `APP_ENV=prod`). Con il debug attivo Symfony e DoctrineBundle
conservano in memoria ogni query eseguita (circa 40.000 insert): con `memory_limit=128M` l'import va in
errore anche se lavora a blocchi. Senza debug è stato verificato a 128 MB. Per lo stesso motivo in
produzione conviene il comando, pianificato con cron, invece della rotta `POST /api/comuni/import`:

```cron
0 4 * * 1 cd /var/www/app && php bin/console app:istat:import-comuni --no-debug
```

## 12. Esempi di risposta

`GET /api/comuni/021008`: comune bilingue, con i codici storici:

```json
{
    "id": 831,
    "codiceIstat": "021008",
    "codiceProvinciaStorico": "021",
    "progressivo": "008",
    "codiceNumerico": 21008,
    "denominazione": "Bolzano",
    "denominazioneAltraLingua": "Bozen",
    "denominazioneUfficiale": "Bolzano/Bozen",
    "attivo": true,
    "capoluogo": true,
    "codiceCatastale": "A952",
    "nuts": {
        "nuts1": "ITH",
        "nuts2": "ITH1",
        "nuts3": "ITH10"
    },
    "provincia": {
        "id": 72,
        "codice": "ITD10",
        "denominazione": "Bolzano/Bozen",
        "sigla": "BZ",
        "attiva": true,
        "codiceUts": "021",
        "tipologiaUts": "ProvinciaAutonoma",
        "codiceStorico": "021",
        "regione": {
            "id": 20,
            "codice": "ITD1",
            "denominazione": "Provincia Autonoma Bolzano / Bozen",
            "codiceIstat": "04"
        },
        "ripartizione": {
            "id": 1,
            "codice": "ITD",
            "denominazione": "Nord-est"
        }
    },
    "codiciStorici": [
        {
            "codifica": "107_province_2017_2025",
            "codice": 21008
        },
        {
            "codifica": "110_province_2010_2016",
            "codice": 21008
        },
        {
            "codifica": "107_province_2006_2009",
            "codice": 21008
        },
        {
            "codifica": "103_province_1995_2005",
            "codice": 21008
        }
    ]
}
```

`GET /api/comuni/113004`: comune vigente nella nuova provincia Gallura Nord-Est Sardegna:

```json
{
    "id": 9006,
    "codiceIstat": "113004",
    "codiceProvinciaStorico": "113",
    "progressivo": "004",
    "codiceNumerico": 113004,
    "denominazione": "Arzachena",
    "denominazioneAltraLingua": null,
    "denominazioneUfficiale": "Arzachena",
    "attivo": true,
    "capoluogo": false,
    "codiceCatastale": "A453",
    "nuts": {
        "nuts1": "ITG",
        "nuts2": "ITG2",
        "nuts3": "ITG2D"
    },
    "provincia": {
        "id": 112,
        "codice": "IT113",
        "denominazione": "Gallura Nord-Est Sardegna",
        "sigla": "OT",
        "attiva": true,
        "codiceUts": "113",
        "tipologiaUts": "Provincia",
        "codiceStorico": "113",
        "regione": {
            "id": 5,
            "codice": "ITG2",
            "denominazione": "Sardegna",
            "codiceIstat": "20"
        },
        "ripartizione": {
            "id": 5,
            "codice": "ITG",
            "denominazione": "Isole"
        }
    },
    "codiciStorici": [
        {
            "codifica": "107_province_2017_2025",
            "codice": 90006
        },
        {
            "codifica": "110_province_2010_2016",
            "codice": 104004
        },
        {
            "codifica": "107_province_2006_2009",
            "codice": 104004
        },
        {
            "codifica": "103_province_1995_2005",
            "codice": 90006
        }
    ]
}
```

`GET /api/comuni/090006`: lo stesso comune con il codice precedente, oggi soppresso:

```json
{
    "id": 399,
    "codiceIstat": "090006",
    "codiceProvinciaStorico": "090",
    "progressivo": "006",
    "codiceNumerico": 90006,
    "denominazione": "Arzachena",
    "denominazioneAltraLingua": null,
    "denominazioneUfficiale": "Arzachena",
    "attivo": false,
    "capoluogo": null,
    "codiceCatastale": null,
    "nuts": {
        "nuts1": null,
        "nuts2": null,
        "nuts3": null
    },
    "provincia": {
        "id": 46,
        "codice": "ITG25",
        "denominazione": "Sassari",
        "sigla": "SS",
        "attiva": true,
        "codiceUts": "312",
        "tipologiaUts": "CittaMetropolitana",
        "codiceStorico": "112",
        "regione": {
            "id": 5,
            "codice": "ITG2",
            "denominazione": "Sardegna",
            "codiceIstat": "20"
        },
        "ripartizione": {
            "id": 5,
            "codice": "ITG",
            "denominazione": "Isole"
        }
    },
    "codiciStorici": []
}
```

## 13. Particolarità dei dati da conoscere

- **Comuni soppressi**: la codelist SDMX è storica. Lo stesso comune può comparire con più codici
  (Arzachena `090006` soppresso e `113004` vigente). Filtra con `attivo = true` per l'elenco attuale.
- **Province `IT1nn`**: le province istituite dopo la codifica NUTS hanno codici come `IT108`
  (Monza e della Brianza), `IT109` (Fermo), `IT110` (Barletta-Andria-Trani), `IT113` (Gallura
  Nord-Est Sardegna) e `IT119` (Sulcis Iglesiente). Servono `snipershady/istat-rest-api` con
  `TerritoryLevel` aggiornato, che le riconosce come province.
- **Trentino-Alto Adige**: nella codelist SDMX il livello NUTS2 dei suoi comuni è la **provincia
  autonoma** (`ITD1` Bolzano, `ITD2` Trento). Le due righe `Regione` hanno entrambe `codiceIstat = "04"`:
  per raggruppare per regione amministrativa usa `codiceIstat`.
- **Codici SDMX e NUTS 2024 sono diversi**: Bolzano è `ITD10` nella gerarchia SDMX (chiave naturale della
  provincia) e `ITH10` come NUTS3 2024 (`Comune.nuts3`). Per gli scambi con Eurostat usa `nuts3`.
- **Province soppresse**: `ITG29` (Olbia-Tempio), `ITG2C` (Carbonia-Iglesias) e `IT111` (Sud Sardegna)
  hanno solo comuni soppressi e risultano `attiva = false`. La sigla `OT` è oggi di Gallura Nord-Est
  Sardegna: per questo `sigla_automobilistica` non è UNIQUE.
- **Friuli-Venezia Giulia**: Udine, Gorizia, Trieste e Pordenone hanno tipologia
  `UnitaNonAmministrativa`. I codici esistono a fini statistici, ma le province sono state soppresse
  come enti.
- **Più capoluoghi**: Barletta-Andria-Trani, Massa-Carrara, Pesaro e Urbino e Forlì-Cesena hanno
  più comuni con `capoluogo = true` (legenda ufficiale ISTAT).
- **Rate limit**: l'import fa 1 richiesta all'API SDMX. Non lanciarlo da più processi in parallelo.
- Per i dettagli della libreria vedi `README.md` e `AGENTS_ISTAT_REST_API.md`.
