# snipershady/istat-rest-api: guida per agenti

Riferimento operativo per integrare la libreria `snipershady/istat-rest-api` in un progetto PHP.
È pensato per essere incluso in un prompt o in `AGENTS.md` con `@AGENTS_ISTAT_REST_API.md`
(o `@vendor/snipershady/istat-rest-api/AGENTS_ISTAT_REST_API.md`).

La libreria interroga i web service SDMX REST dell'ISTAT (`https://esploradati.istat.it/SDMXWS/rest`)
e restituisce oggetti tipizzati e immutabili: elenco dei dataflow, codelist (comuni, province,
regioni, codici ATECO...), strutture dei dati, serie statistiche e valori disponibili.
Supporta l'API **v1** (SDMX 2.1, default) e **v2** (SDMX 3.0) con la stessa interfaccia.

Per integrare ATECO o comuni in **Symfony + Doctrine** parti dagli esempi verificati
`EXAMPLE_ATECO.md` e `EXAMPLE_COMUNI.md`, descritti al §11.

---

## 1. Regole obbligatorie

Rispettale sempre: violarle porta a blocchi dell'IP o a timeout.

1. **Rate limit ISTAT: 5 richieste al minuto per IP.** Oltre, l'IP viene **bloccato per 1-2 giorni**.
   - Avvolgi sempre il client PSR-18 in `Istatrestapi\Http\RateLimitedHttpClient` (default 5 richieste / 60 s).
   - Usa **una sola istanza** di `RateLimitedHttpClient` per processo, condivisa da tutti gli `IstatClient`
     (anche tra v1 e v2). Il limiter conta solo nel processo corrente: con più worker/processi serve
     un limite a livello applicativo (coda, lock, cache).
   - Mai chiamate in loop su molti dataflow o codici. Una query sui dati può restituire molte serie:
     usa chiavi multi-valore e filtri invece di N richieste.
2. **Timeout lunghi.** Alcune risposte richiedono **minuti**: l'elenco dei dataflow ~2,5 min (7 MB),
   le query sui dati fino a ~5 min. Imposta un timeout del client HTTP di **almeno 600 s**. Non
   eseguire queste chiamate durante una richiesta web sincrona: usa job, comandi CLI o code.
3. **Cache.** Le codelist (territori, ATECO) e le strutture cambiano raramente: mettile in cache
   con TTL lungo (es. 24 h - 7 giorni). Gli oggetti restituiti sono `final readonly` e serializzabili.
4. **Nessuna chiamata di rete nei test** dell'applicazione: inietta un client PSR-18 finto (vedi §8).
5. **Non inventare id.** Dataflow, codelist e codici di dimensione vanno verificati (con `dataflow()`,
   `dataStructureOf()`, `availableValues()` o la codelist) prima di essere scritti nel codice.
   Quelli verificati sono in §6. L'elenco completo di dataflow e codelist, per tema, è in
   `docs/INVENTARIO_DATI_ISTAT.md` nel repository GitHub della libreria (non è incluso nel pacchetto
   Composer): usalo per trovare l'id giusto, poi verificalo con la libreria.

---

## 2. Installazione

```bash
composer require snipershady/istat-rest-api
# un'implementazione PSR-18 + PSR-17 a scelta, ad esempio:
composer require symfony/http-client nyholm/psr7
# oppure: composer require guzzlehttp/guzzle
```

Requisiti: PHP >= 8.4.

---

## 3. Bootstrap

### Symfony HttpClient + nyholm/psr7

```php
use Istatrestapi\Http\RateLimitedHttpClient;
use Istatrestapi\IstatClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

$factory = new Psr17Factory();
$http = new RateLimitedHttpClient(
    new Psr18Client(HttpClient::create(['timeout' => 600]), $factory, $factory),
);
$istat = new IstatClient($http, $factory);
```

### Guzzle

```php
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;

$http = new RateLimitedHttpClient(new Client(['timeout' => 600]));
$istat = new IstatClient($http, new HttpFactory());
```

Gli stati HTTP di errore li gestisce la libreria: `sendRequest()` (PSR-18) di Guzzle non solleva eccezioni per 4xx/5xx.

### Come funziona il trasporto HTTP

- La libreria **non esegue chiamate HTTP da sola** (niente curl interno): usa sempre un client
  **PSR-18** (`Psr\Http\Client\ClientInterface`) e una factory **PSR-17** (`RequestFactoryInterface`)
  passati al costruttore di `IstatClient`. Senza un'implementazione installata non funziona.
- Il client HTTP **non conosce gli endpoint ISTAT**: riceve richieste con l'URL già completo. Gli URL li
  costruisce la libreria (radice da `ClientConfig::$baseUrl`, path e parametri dal dialetto v1/v2).
  Chi usa la libreria chiama metodi (`ateco()`, `data($query)`...), non URL; `uriFor($query)` mostra
  l'URL che verrà chiamato.
- Il `base_uri` di un client Symfony "scoped" (vedi `EXAMPLE_*.md`) serve solo ad applicare il timeout
  lungo alle richieste verso ISTAT, non a definire gli endpoint.
- Per cambiare indirizzo o fornitore SDMX si cambia `ClientConfig` (`baseUrl`, `agencyId`), non il client.

### Configurazione (`Istatrestapi\Config\ClientConfig`)

```php
use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Config\ClientConfig;

new ClientConfig(
    baseUrl: ClientConfig::DEFAULT_BASE_URL,  // 'https://esploradati.istat.it/SDMXWS/rest'
    agencyId: 'IT1',                          // agenzia ISTAT
    language: 'it',                           // header Accept-Language; null per non inviarlo
    apiVersion: ApiVersion::V1,               // oppure ApiVersion::V2
);
```

### Container DI (esempio Symfony `services.yaml`)

```yaml
services:
    Nyholm\Psr7\Factory\Psr17Factory: ~
    istat.psr18:
        class: Symfony\Component\HttpClient\Psr18Client
        arguments: ['@istat.symfony_client', '@Nyholm\Psr7\Factory\Psr17Factory', '@Nyholm\Psr7\Factory\Psr17Factory']
    istat.symfony_client:
        class: Symfony\Contracts\HttpClient\HttpClientInterface
        factory: ['Symfony\Component\HttpClient\HttpClient', 'create']
        arguments: [{ timeout: 600 }]
    Istatrestapi\Http\RateLimitedHttpClient:
        arguments: ['@istat.psr18']
    Istatrestapi\IstatClient:
        arguments: ['@Istatrestapi\Http\RateLimitedHttpClient', '@Nyholm\Psr7\Factory\Psr17Factory']
```

Registra `IstatClient` come **singleton** (servizio condiviso), così il rate limiter è unico.

---

## 4. Mappa dell'API

### `Istatrestapi\IstatClient`

| Metodo | Ritorna | Note |
|---|---|---|
| `territories()` | `Classification\Territories` | codelist `CL_ITTER107` (comuni, province, regioni) |
| `ateco()` | `Classification\AtecoCodes` | codelist `CL_ATECO_2007` |
| `codelist(KnownCodelist\|string $id, string $version = 'latest')` | `Model\Codelist` | qualsiasi codelist |
| `dataflows()` | `list<Model\Dataflow>` | ~5000 elementi, **lenta**: mettila in cache |
| `dataflow(string $id, string $version = 'latest')` | `Model\Dataflow` | |
| `dataStructure(string $id, string $version = 'latest')` | `Model\DataStructure` | DSD per id |
| `dataStructureOf(Dataflow $dataflow)` | `Model\DataStructure` | DSD del dataflow |
| `data(Query\DataQuery $query)` | `Model\DataSet` | serie e osservazioni |
| `dataCsv(Query\DataQuery $query)` | `string` | SDMX-CSV grezzo |
| `availableValues(string $dataflowId, ?DataKey $key = null)` | `Model\AvailableValues` | codici presenti per dimensione |
| `availability(Query\AvailabilityQuery $query)` | `Model\AvailableValues` | versione con tutti i parametri |
| `raw(QueryInterface $query, ?Http\MediaType $accept = null)` | `string` | corpo grezzo (es. XML) |
| `uriFor(QueryInterface $query)` | `string` | URL che verrebbe chiamato (debug, chiavi di cache) |
| `reference(string $id, string $version = 'latest')` | `Query\ArtefactReference` | riferimento con l'agenzia configurata |

### Query (`Istatrestapi\Query`)

```php
new DataQuery(
    ArtefactReference $dataflow,           // es. $istat->reference('22_289_DF_DCIS_POPRES1_1') o $dataflow->reference
    ?DataKey $key = null,                  // null = tutte le serie
    ?string $startPeriod = null,           // '2024', '2024-03', '2024-03-15', '2024-Q1', '2024-S2', '2024-W05', '2024-M01'
    ?string $endPeriod = null,
    ?int $firstNObservations = null,       // >= 1
    ?int $lastNObservations = null,        // >= 1, utile per "ultimo dato disponibile"
    DataDetail $detail = DataDetail::Full, // DataOnly | SeriesKeysOnly | NoData
    bool $includeHistory = false,
);

DataKey::all();                                       // tutte le serie
DataKey::fromString('A.IT+ITC1..9');                  // '.' separa le dimensioni, '+' = OR, vuoto = wildcard
DataKey::fromDimensions(['A', ['IT', 'ITC1'], null, '9']);
$structure->keyFor(['FREQ' => 'A', 'REF_AREA' => ['IT', 'ITC1']]); // per id di dimensione: CONSIGLIATO

new AvailabilityQuery($reference, ?DataKey $key, string $componentId = 'all', AvailabilityMode $mode = AvailabilityMode::Available, ?string $startPeriod, ?string $endPeriod);
new StructureQuery(StructureType $type, ArtefactReference $reference, StructureDetail $detail = StructureDetail::Full, References $references = References::None);
```

Preferisci `DataStructure::keyFor()` alle chiavi scritte a mano: rispetta l'ordine delle dimensioni
e solleva `\InvalidArgumentException` se un id di dimensione non esiste.

### Modelli (`Istatrestapi\Model`), tutti `final readonly`

| Classe | Proprietà / metodi principali |
|---|---|
| `Code` | `id`, `name`, `names` (`array<lingua, nome>`), `parentId`, `annotations`; `nameIn('it')`, `annotation($type)` |
| `Codelist` (`Countable`) | `reference`, `name`, `names`, `codes` (`list<Code>`); `find($id)`, `childrenOf($id)`, `roots()`, `ancestorsOf($id)`, `filter(callable)`, `search($term)` |
| `Dataflow` | `reference`, `name`, `names`, `structure` (`?ArtefactReference` della DSD), `annotations`; `id()`, `nameIn()`, `lastUpdate()`, `metadataUrl()` |
| `DataStructure` | `reference`, `dimensions` (`list<Component>` ordinate per chiave), `timeDimension`, `attributes`, `primaryMeasureId`; `dimension($id)`, `dimensionIds()`, `keyFor(array)` |
| `Component` | `id`, `position` (base 0), `codelist` (`?ArtefactReference`), `conceptUrn`, `assignmentStatus` |
| `DataSet` (`Countable`) | `name`, `series` (`list<Series>`); `filter(['SEX' => '1'])` |
| `Series` | `dimensions` (`array<id, ComponentValue>`), `attributes`, `observations` (ordinate per periodo); `key()`, `dimension($id)`, `observation($period)`, `toArray()` (`array<periodo, ?float>`) |
| `Observation` | `period`, `value` (`?string` grezzo), `attributes` (es. `OBS_STATUS`); `numericValue()` (`?float`) |
| `ComponentValue` | `id` (codice), `name` (etichetta) |
| `AvailableValues` | `values` (`array<id, list<codice>>`); `for($componentId)`, `componentIds()` |

### Classificazioni (`Istatrestapi\Classification`)

`Territories` (da `$istat->territories()`):
`municipalities()`, `provinces()`, `regions()`, `ofLevel(TerritoryLevel)`, `municipalitiesOf($provinceNuts3)`,
`ancestorOf($code, TerritoryLevel)`, `find($code)`, `searchMunicipalities($term)`, `codelist`.

`TerritoryLevel::classify(string $code): ?TerritoryLevel`, con i casi `Country` (`IT`), `Area` (`ITC`),
`Region` (`ITC1`, `ITDA`), `Province` (`ITC11`, `ITC4A`, e `IT108`…`IT119` per le province più recenti)
e `Municipality` (6 cifre, `001272`).

`AtecoCodes` (da `$istat->ateco()`):
`sections()`, `ofLevel(AtecoLevel)`, `find($code)`, `childrenOf($code)`, `sectionOf($code)`, `search($term)`, `codelist`.
Accettano anche la notazione puntata (`'01.11'` = `'0111'`).

`AtecoLevel::classify(Code): ?AtecoLevel`, con i casi `Section`, `Division`, `Group`, `ClassLevel`, `Category`
e `Subcategory`. `AtecoLevel::format('01110')` restituisce `'01.11.0'`.

---

## 5. Ricette

```php
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Classification\TerritoryLevel;
use Istatrestapi\Query\DataQuery;

// Comuni di una provincia (codice NUTS3), con regione
$territories = $istat->territories();
foreach ($territories->municipalitiesOf('ITC11') as $comune) {
    $regione = $territories->ancestorOf($comune->id, TerritoryLevel::Region);
    echo $comune->id, ' ', $comune->name, ' (', $regione?->name, ")\n";
}

// Validare un codice ISTAT di comune (6 cifre, es. '001272'; non è il codice catastale)
$isValid = TerritoryLevel::Municipality === TerritoryLevel::classify($code) && null !== $territories->find($code);

// Validare e descrivere un codice ATECO inserito dall'utente
$ateco = $istat->ateco();
$code = $ateco->find('47.11');                      // null se inesistente
$level = null === $code ? null : AtecoLevel::classify($code);
$section = $ateco->sectionOf('47.11');               // sezione G

// Ultimo dato disponibile: popolazione residente in Italia
$dataflow = $istat->dataflow('22_289_DF_DCIS_POPRES1_1');
$structure = $istat->dataStructureOf($dataflow);
$key = $structure->keyFor(['FREQ' => 'A', 'REF_AREA' => 'IT', 'DATA_TYPE' => 'JAN', 'SEX' => '9', 'AGE' => 'TOTAL', 'MARITAL_STATUS' => '99']);
$dataSet = $istat->data(new DataQuery($dataflow->reference, $key, lastNObservations: 1));
$latest = $dataSet->series[0]->observations[0] ?? null;  // $latest->period, $latest->numericValue()

// Serie storica di più territori in una sola richiesta
$key = $structure->keyFor(['FREQ' => 'A', 'REF_AREA' => ['ITC1', 'ITC4'], 'DATA_TYPE' => 'JAN', 'SEX' => '9', 'AGE' => 'TOTAL', 'MARITAL_STATUS' => '99']);
foreach ($istat->data(new DataQuery($dataflow->reference, $key, startPeriod: '2020'))->series as $series) {
    $series->dimension('REF_AREA')?->name;   // "Piemonte", "Lombardia"
    $series->toArray();                      // array<periodo, ?float>, es. ['2020' => …, '2021' => …]
}

// Scoprire quali codici esistono per una dimensione prima di costruire la chiave (API v1)
$istat->availableValues('22_289_DF_DCIS_POPRES1_1')->for('AGE');

// Trovare un dataflow per nome (lenta: mettere in cache il risultato di dataflows())
$matches = array_filter($istat->dataflows(), static fn ($df) => str_contains(mb_strtolower($df->nameIn('it')), 'popolazione'));
```

Esempio di cache (Symfony Cache Contracts):

```php
use Symfony\Contracts\Cache\ItemInterface;

$territories = $cache->get('istat.territories', static function (ItemInterface $item) use ($istat) {
    $item->expiresAfter(7 * 86400);

    return $istat->territories();
});
```

Con PSR-16 (`Psr\SimpleCache\CacheInterface`):

```php
$key = 'istat.'.sha1($istat->uriFor($query)); // le chiavi PSR-16 non ammettono ":" e "/": usa un hash dell'URL
$dataSet = $cache->get($key);
if (null === $dataSet) {
    $dataSet = $istat->data($query);
    $cache->set($key, $dataSet, 86400);
}
```

---

## 6. Identificativi verificati

| Cosa | Id |
|---|---|
| Agenzia ISTAT | `IT1` |
| Codelist territori | `CL_ITTER107` (`KnownCodelist::Territory`), storica: include comuni soppressi |
| Codelist ATECO 2007 | `CL_ATECO_2007` (`KnownCodelist::Ateco2007`) |
| Popolazione residente al 1° gennaio, Italia/regioni/province | dataflow `22_289_DF_DCIS_POPRES1_1`, DSD `DCIS_POPRES1` |
| Dimensioni di `DCIS_POPRES1` | `FREQ` (`A`), `REF_AREA` (`CL_ITTER107`), `DATA_TYPE` (`JAN`), `SEX` (`1` maschi, `2` femmine, `9` totale), `AGE` (`TOTAL`, `Y0`…`Y99`, `Y_GE100`), `MARITAL_STATUS` (`99` totale) + `TIME_PERIOD` |

Formati dei codici territoriali: comune = 6 cifre (`001272` Torino), provincia = NUTS3 (`ITC11`)
oppure `IT1nn` per le province istituite dopo la codifica NUTS (`IT108` Monza e della Brianza),
regione = NUTS2 (`ITC1`; per il Trentino-Alto Adige le province autonome `ITD1`/`ITD2`),
ripartizione = NUTS1 (`ITC`), Italia = `IT`. Questi codici territoriali SDMX **non** coincidono sempre con
i NUTS 2024 ufficiali (Bolzano: `ITD10` in SDMX, `ITH10` in NUTS 2024).

La codelist ha solo codice, nome e genitore. Codice catastale, sigla automobilistica, capoluogo,
denominazione bilingue e NUTS 2024 sono nell'XLSX ufficiale "Elenco dei comuni italiani", che la libreria
**non** legge: vedi `EXAMPLE_COMUNI.md` per come combinarli. Usa l'XLSX, non il CSV, che è fermo al 2024.
I codici ATECO ISTAT sono senza punti (`0111`); la notazione puntata è accettata in input.

Per qualunque altro dataflow: recupera la DSD con `dataStructureOf()` e i codici effettivamente
presenti con `availableValues()` **prima** di scrivere chiavi nel codice.

Esempi completi di integrazione in Symfony 8.2 + Doctrine (entity, import, controller):
`EXAMPLE_ATECO.md` e `EXAMPLE_COMUNI.md` (§11).

---

## 7. API v1 o v2

Si sceglie con `ClientConfig(apiVersion: ApiVersion::V2)`. Metodi, query e modelli restano identici
e restituiscono lo stesso risultato: la traduzione (path, `~`/`*`, `DataDetail` → `attributes`/`measures`)
è automatica.

| | v1 (default) | v2 |
|---|---|---|
| Uso consigliato | default, filtra tutto sul server | nomi in tutte le lingue nella stessa risposta |
| Chiavi multi-valore (`IT+ITC1`) | filtrate dal server | dimensione scaricata per intero (`*`) e filtrata in memoria |
| `endPeriod` | filtrato dal server | applicato in memoria (ISTAT ignora `c[TIME_PERIOD]=le:`) |
| `dataCsv()` | esatto | **non** filtrato lato client: può contenere più righe del richiesto |
| `availableValues()` | funziona | **ISTAT oggi restituisce una risposta vuota** → usa v1 |
| Media type `raw()` | `MediaType::StructureXml`, `GenericDataXml`... | `MediaType::StructureXmlV3`, `DataXmlV3`... |

Con chiavi multi-valore su dimensioni con molti codici (es. tutti i comuni) preferisci la v1:
in v2 la risposta comprende tutti i codici della dimensione.

Risposta HTTP 200 con corpo vuoto ⇒ `ResponseParseException` ("risposta vuota"): è il modo in cui
ISTAT v2 segnala una query che non sa eseguire.

Per usarle entrambe crea due `IstatClient` passando **la stessa** istanza di `RateLimitedHttpClient`.

---

## 8. Errori

Tutte le eccezioni di runtime estendono `Istatrestapi\Exception\IstatApiException`:

| Eccezione | Causa | Azione suggerita |
|---|---|---|
| `TransportException` | rete, DNS, timeout del client | riprovare più tardi; verificare il timeout (>= 600 s) |
| `NotFoundException` | HTTP 404: artefatto inesistente o nessun dato per la chiave/periodo | controllare id e chiave con `availableValues()` |
| `HttpErrorException` | altri stati non 2xx; `statusCode`, `uri`, `bodyExcerpt` | se `isRetryable()` (429/5xx): retry con backoff di minuti, mai immediato |
| `ResponseParseException` | risposta non conforme a SDMX-JSON | segnalare; provare `raw()` per ispezionare |

Argomenti non validi (id, codici, periodi, `lastNObservations < 1`, dimensioni sconosciute in `keyFor`)
sollevano `\InvalidArgumentException` **prima** di qualsiasi chiamata di rete.

```php
use Istatrestapi\Exception\HttpErrorException;
use Istatrestapi\Exception\IstatApiException;
use Istatrestapi\Exception\NotFoundException;

try {
    $dataSet = $istat->data($query);
} catch (NotFoundException) {
    $dataSet = null;                 // nessun dato: non è un errore applicativo
} catch (HttpErrorException $e) {
    if ($e->isRetryable()) { /* rimettere il job in coda con ritardo */ }
    throw $e;
} catch (IstatApiException $e) {
    // rete o formato
}
```

---

## 9. Test dell'applicazione

Non usare la rete nei test. `IstatClient` accetta qualsiasi `Psr\Http\Client\ClientInterface`:
inietta un client finto che restituisce risposte salvate (SDMX-JSON reale catturato una volta).

```php
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class FixtureHttpClient implements ClientInterface
{
    /** @var list<RequestInterface> */
    public array $requests = [];

    public function __construct(private readonly string $body) {}

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;

        return new Response(200, [], $this->body);
    }
}

$istat = new IstatClient(new FixtureHttpClient(file_get_contents(__DIR__.'/fixtures/codelist_itter107.json')), new Psr17Factory());
```

Per catturare una fixture: `$istat->uriFor($query)` dà l'URL; scaricalo **una volta** rispettando il rate limit.
Nei test non serve `RateLimitedHttpClient`.

---

## 10. Da evitare

- Creare un `IstatClient` o un `RateLimitedHttpClient` per ogni richiesta: il limiter si azzera e l'IP viene bloccato.
- Chiamare `dataflows()` o `territories()` a ogni richiesta web senza cache.
- Chiamare l'API in loop per singolo comune/codice: usa una chiave multi-valore o filtra il `DataSet` in memoria.
- Timeout HTTP di default (spesso 30-60 s): le risposte ISTAT arrivano più tardi.
- Scrivere a mano chiavi come `'A.IT.JAN.9.TOTAL.99'` senza aver verificato la DSD: usa `keyFor()`.
- Considerare `CL_ITTER107` come l'elenco dei soli comuni attuali: contiene anche quelli soppressi.
- Confrontare `Observation::$value` come numero: è una stringa grezza; usa `numericValue()`.
- Usare l'`Elenco-comuni-italiani.csv` ISTAT: è fermo al 2024. Usa l'XLSX (§11).
- Lanciare l'import dei comuni con il debug di Symfony attivo: esaurisce la memoria. Usa `--no-debug`.

---

## 11. Esempi di integrazione Symfony + Doctrine

Due documenti con codice completo, **eseguito e verificato** in Symfony 8.2.1 + Doctrine ORM 3.8 +
DBAL 4.6 su PHP 8.5 con i dati reali ISTAT: schema validato, PHPStan livello 8 con
`phpstan/phpstan-doctrine` senza errori, tutte le rotte provate. Quando generi codice per un progetto
Symfony, parti da questi file e mantieni le convenzioni elencate sotto.

### Convenzioni comuni ai due esempi

- **Chiave primaria surrogata** `id` autoincrement su ogni entity (come `make:entity`); le relazioni puntano
  a `id`. I codici ISTAT/ATECO sono **chiavi naturali con vincolo UNIQUE**: le rotte e l'import li usano per
  cercare i record.
- **Prima forma normale**: un valore atomico per colonna, nessun gruppo ripetuto, nessuna colonna ricavabile
  da un'altra (i valori derivati sono metodi, es. `getFormattedCode()`, `getProgressivo()`, `getNuts2()`).
- Configurazione condivisa `config/packages/istat.yaml`: client HTTP Symfony dedicato
  (`timeout: 600`, `max_duration: 900`) → `Psr18Client` → `RateLimitedHttpClient` → `IstatClient`.
  `Psr18Client` fa anche da factory PSR-17.
- Pacchetti: `symfony/orm-pack`, `symfony/http-client`, `nyholm/psr7`, `symfony/clock` (per
  `Psr\Clock\ClockInterface`); `openspout/openspout` solo per i comuni.
- Ogni import è un servizio (`App\Istat\*Importer`) usato sia da un **comando console invokable**
  (`#[AsCommand]` con `__invoke`) sia da una rotta `POST .../import` da proteggere. In produzione usa il
  comando con cron e `--no-debug`.
- Le rotte di lettura usano il **database**; quelle `/istat` leggono da ISTAT con cache Symfony di 7 giorni.
  Gli errori ISTAT (`IstatApiException`) diventano `502 Bad Gateway`.
- Il rate limiter conta per processo: con PHP-FPM ogni richiesta web ha il suo contatore. Per questo ISTAT
  si interroga solo a cache vuota o durante l'import, mai a ogni richiesta.

### `EXAMPLE_ATECO.md`: classificazione ATECO 2007

| Elemento | Contenuto |
|---|---|
| Entity | `App\Entity\AtecoCode`: `id`, `code` (UNIQUE, senza punti), `level` (enum `AtecoLevel` della libreria), `description` (italiano), `parent` e `section` (autoriferimenti), `sortOrder` (annotazione ISTAT `ORDER`), `updatedAt` |
| Ridondanza voluta | `section` è ricavabile da `parent`, ma è tenuta come relazione per filtrare per sezione con una join |
| Import | `AtecoImporter`: 1 richiesta ISTAT (API v1, ~6 s), due passaggi (entity, poi genitore e sezione), esclude gli aggregati statistici (`AtecoLevel::classify() === null`) |
| Risultato reale | 1.916 codici: 21 sezioni, 88 divisioni, 272 gruppi, 615 classi, 920 categorie |
| Rotte | `GET /api/ateco/istat`, `GET /api/ateco?level=&section=&q=`, `GET /api/ateco/{code}` (accetta `01.11` o `0111`, con percorso e figli), `POST /api/ateco/import` |
| Comando | `app:istat:import-ateco` |

ATECO 2025 **non** è disponibile via SDMX ISTAT (verificato su tutte le 584 codelist: esistono solo ATECO
2002 e 2007). La v1 è preferita alla v2 per l'import perché in v2 l'ordine dei codici non segue `ORDER`.

### `EXAMPLE_COMUNI.md`: comuni, province, regioni, ripartizioni

**Fonti** (entrambe necessarie):
- codelist SDMX `CL_ITTER107` tramite `$istat->territories()` (1 richiesta): gerarchia completa e comuni
  **soppressi**, ma solo codice, nome e genitore;
- XLSX ufficiale `https://www.istat.it/storage/codici-unita-amministrative/Elenco-comuni-italiani.xlsx`
  (primo foglio, 27 colonne): codice catastale, sigla, capoluogo, altra lingua, codici storici, codici
  regione/UTS, NUTS 2024, solo per i comuni **vigenti**. Un comune è `attivo` se è nell'XLSX.

**Modello** (`id` surrogato + codice UNIQUE ovunque):

```
ripartizione 1──N regione 1──N provincia 1──N comune 1──N comune_codice_storico
```

| Entity | Campi principali |
|---|---|
| `Ripartizione` | `codice` (`ITC`), `denominazione`, `codiceIstat` (1-5) |
| `Regione` | `codice` (`ITC1`), `denominazione`, `ripartizione`, `codiceIstat` (`01`-`20`, **non** UNIQUE: Trentino ha `ITD1` e `ITD2` entrambe `04`) |
| `Provincia` | `codice` (`ITC11`, `IT108`), `denominazione`, `regione`, `attiva`, `codiceUts`, `tipologiaUts` (enum `TipologiaUts` 1-5), `codiceStorico`, `siglaAutomobilistica` (non UNIQUE: `OT` riassegnata) |
| `Comune` | `codiceIstat` (`001272`), `denominazione` (italiano), `denominazioneAltraLingua`, `denominazioneUfficiale`, `provincia`, `attivo`, `capoluogo`, `codiceCatastale`, `nuts3`, `sortOrder`, `codiciStorici` |
| `ComuneCodiceStorico` | `comune`, `codifica` (enum `CodificaStorica`: 107/110/107/103 province), `codice`; UNIQUE (`comune_id`, `codifica`) |

**Scelte di normalizzazione da non annullare**, verificate sui dati reali:
- i 4 codici storici dell'XLSX sono un gruppo ripetuto → tabella `comune_codice_storico`, non 4 colonne;
- "Bolzano/Bozen" → `denominazione` + `denominazioneAltraLingua`. `denominazioneUfficiale` è un attributo
  distinto perché non è ricostruibile (separatore `/` per 116 comuni, `-` per 8);
- codice provincia storico, progressivo e codice numerico derivano dal codice ISTAT → metodi, non colonne;
- NUTS1 e NUTS2 sono prefissi di NUTS3 → solo `nuts3`, che resta sul **comune** perché tre province sarde
  (`ITG26`, `ITG27`, `ITG2A`) hanno comuni in due NUTS3.

**Import** (`ComuniImporter` + `ElencoComuniReader`):
- fase 1: gerarchia (ripartizioni, regioni, province) e `flush`;
- fase 2: comuni **a blocchi di 500** con `flush()` + `clear()` e `getReference()` per le province;
- il lettore XLSX verifica l'intestazione e si ferma se ISTAT cambia le colonne; "N.d." diventa `NULL`;
- un comune soppresso passa ad `attivo = false` e conserva gli ultimi dati noti;
- risultato reale: 9.380 comuni (7.894 vigenti, 1.486 soppressi), 31.576 codici storici, 113 province
  (3 soppresse: `ITG29`, `ITG2C`, `IT111`), 21 regioni; circa 20 s con `memory_limit=128M`;
- **sempre con `--no-debug`**: con il debug attivo Symfony conserva ogni query (circa 40.000) e la memoria
  si esaurisce anche lavorando a blocchi.

| Rotta | Descrizione |
|---|---|
| `GET /api/comuni/istat` | tutti i comuni SDMX (codice, nome, provincia), cache 7 giorni |
| `GET /api/comuni?provincia=&regione=&attivi=&q=&limit=&offset=` | ricerca; `provincia` accetta sigla (`TO`) o codice (`ITC11`), `regione` codice ISTAT (`01`) o territoriale (`ITC1`) |
| `GET /api/comuni/{codiceIstat}` | scheda completa con codici storici |
| `GET /api/comuni/catastale/{codice}` | ricerca per codice catastale |
| `GET /api/comuni/province?attive=0` | province, comprese le soppresse |
| `POST /api/comuni/import` | sincronizzazione (preferire il comando `app:istat:import-comuni`) |

Codici SDMX e NUTS 2024 **non coincidono** (Bolzano `ITD10` vs `ITH10`): la gerarchia usa i codici SDMX,
`Comune::$nuts3` quelli NUTS 2024 per Eurostat.

