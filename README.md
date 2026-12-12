# istat-rest-api

Client PHP tipizzato per i web service **SDMX REST** dell'ISTAT
(`https://esploradati.istat.it/SDMXWS/rest`): elenco dei dataflow, codelist
(comuni, province, regioni, codici ATECO...), Data Structure Definition, dati
statistici e valori disponibili.

- PHP **8.4+**, `declare(strict_types=1)` ovunque, classi `final`/`readonly`
- Supporta sia l'**API SDMX REST v1** (SDMX 2.1) sia la **v2** (SDMX 3.0), con la stessa interfaccia
- Nessuna dipendenza da un client HTTP specifico: usa **PSR-18** / **PSR-17**
- Risposte SDMX-JSON convertite in modelli immutabili (`Codelist`, `Code`, `Dataflow`, `DataStructure`, `DataSet`, `Series`, `Observation`)
- Rate limiter integrato conforme ai limiti ISTAT
- Qualità: Rector, php-cs-fixer, PHPStan livello `max` (strict + bleeding edge), PHPUnit con coverage 100%

## Installazione

```bash
composer require snipershady/istat-rest-api
# un'implementazione PSR-18 + PSR-17, ad esempio:
composer require symfony/http-client nyholm/psr7
```

## Avvertenze sul servizio ISTAT

- **Rate limit**: al massimo **5 richieste al minuto per IP**; oltre, l'IP viene bloccato per 1-2 giorni.
  Avvolgi sempre il client in `RateLimitedHttpClient` (default: 5 richieste / 60 s, per processo).
  Per uso intensivo metti in cache le risposte (le codelist cambiano raramente).
- **Lentezza**: alcune risposte richiedono **minuti** (elenco completo dei dataflow ~2,5 min / 7 MB; query sui dati fino a ~5 min).
  Configura timeout generosi (es. 600 s).

## Uso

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

### API v1 o v2

La versione si sceglie una volta, in configurazione; tutti i metodi e le query restano identici.

```php
use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Config\ClientConfig;

$istat = new IstatClient($http, $factory, new ClientConfig(apiVersion: ApiVersion::V2));
```

| | v1 (default) | v2 |
|---|---|---|
| Path | `/rest/codelist/IT1/ID/latest`, `/rest/data/IT1,ID/KEY` | `/rest/v2/structure/codelist/IT1/ID/~`, `/rest/v2/data/dataflow/IT1/ID/~/KEY` |
| Formato | SDMX-JSON 1.0 | SDMX-JSON 2.0 (nomi in tutte le lingue nella stessa risposta) |
| Periodi | `startPeriod`/`endPeriod` lato server | inizio con `c[TIME_PERIOD]=ge:…`, fine applicata lato client |
| Chiavi multi-valore | `A.IT+ITC1` lato server | dimensione richiesta con `*`, serie filtrate lato client |

La traduzione è automatica: `DataQuery(startPeriod: '2020')`, `DataKey::fromString('A.IT+ITC1')`,
`DataDetail::SeriesKeysOnly` ecc. funzionano con entrambe le versioni e restituiscono lo stesso risultato.

> Limiti del servizio ISTAT v2 (verificati a dicembre 2026), compensati dalla libreria:
> più chiavi separate da virgola o codici uniti da `+` producono una risposta vuota, `c[REF_AREA]=…`
> e `c[TIME_PERIOD]=le:…` vengono ignorati. Per questo, in v2, le dimensioni con più codici vengono
> scaricate per intero e filtrate in memoria: con molti codici conviene la v1, che filtra sul server.
> `dataCsv()` restituisce il CSV così com'è, senza questo filtro.

> Nota: sul servizio ISTAT l'endpoint `availability` v2 restituisce attualmente un messaggio vuoto
> (verificato a dicembre 2026); per i valori disponibili conviene la v1.

### Comuni, province, regioni (CL_ITTER107)

```php
use Istatrestapi\Classification\TerritoryLevel;

$territories = $istat->territories();

$territories->municipalities();              // list<Code>: tutti i comuni (codice ISTAT a 6 cifre)
$territories->provinces();                   // codici NUTS3, es. ITC11 Torino
$territories->regions();                     // codici NUTS2, es. ITC1 Piemonte
$territories->municipalitiesOf('ITC11');     // comuni della provincia di Torino
$territories->find('001272')?->name;         // "Torino"
$territories->ancestorOf('001272', TerritoryLevel::Region)?->name; // "Piemonte"
$territories->searchMunicipalities('aglie');
```

> La codelist è storica: contiene anche comuni e province soppressi o ridenominati.

### Codici ATECO 2007 (CL_ATECO_2007)

```php
use Istatrestapi\Classification\AtecoLevel;

$ateco = $istat->ateco();
$ateco->sections();                          // sezioni A..U
$ateco->find('01.11');                       // accetta anche la notazione puntata
$ateco->childrenOf('01.11');
$ateco->sectionOf('01.11.0')?->name;
$ateco->search('cereali');
AtecoLevel::format('01110');                 // "01.11.0"
```

### Qualsiasi codelist

```php
use Istatrestapi\KnownCodelist;

$codelist = $istat->codelist('CL_SEXISTAT1');
$codelist = $istat->codelist(KnownCodelist::Territory);
$codelist->find('IT');
$codelist->childrenOf('ITC');
$codelist->ancestorsOf('001272');
```

### Dataflow, strutture e dati

```php
use Istatrestapi\Query\DataQuery;

$dataflows = $istat->dataflows();                               // ~5000 dataflow (risposta lenta)
$dataflow  = $istat->dataflow('22_289_DF_DCIS_POPRES1_1');
$structure = $istat->dataStructureOf($dataflow);
$structure->dimensionIds(); // ['FREQ', 'REF_AREA', 'DATA_TYPE', 'SEX', 'AGE', 'MARITAL_STATUS']

// Le dimensioni non indicate restano wildcard; più codici = OR
$key = $structure->keyFor(['FREQ' => 'A', 'REF_AREA' => ['IT', 'ITC1'], 'DATA_TYPE' => 'JAN', 'SEX' => '9', 'AGE' => 'TOTAL', 'MARITAL_STATUS' => '99']);

$dataSet = $istat->data(new DataQuery($dataflow->reference, $key, startPeriod: '2020', endPeriod: '2025'));
foreach ($dataSet->series as $series) {
    echo $series->key(), ' ', $series->dimension('REF_AREA')?->name, PHP_EOL;
    print_r($series->toArray());   // ['2020' => 59641488.0, ...]
}

$csv = $istat->dataCsv($query);                                  // SDMX-CSV grezzo

// Valori effettivamente presenti per ogni dimensione
$available = $istat->availableValues('22_289_DF_DCIS_POPRES1_1');
$available->for('REF_AREA');
```

### Query avanzate

```php
use Istatrestapi\Http\MediaType;
use Istatrestapi\Query\{References, StructureDetail, StructureQuery, StructureType};

$query = new StructureQuery(StructureType::Dataflow, $istat->reference('22_289'), StructureDetail::Full, References::Children);
$istat->uriFor($query);                          // URL che verrà invocato
$xml = $istat->raw($query, MediaType::StructureXml);
```

### Errori

Tutte le eccezioni di runtime estendono `Istatrestapi\Exception\IstatApiException`:

| Eccezione | Quando |
|---|---|
| `TransportException` | errore di rete / timeout del client PSR-18 |
| `NotFoundException` | HTTP 404 (artefatto inesistente o nessun dato) |
| `HttpErrorException` | altri stati HTTP non 2xx; `isRetryable()` per 429/5xx |
| `ResponseParseException` | risposta non conforme a SDMX-JSON |

Gli argomenti non validi (id, codici, periodi) sollevano `\InvalidArgumentException` prima di qualsiasi chiamata di rete.

## Sviluppo

```bash
composer qa                 # validate + audit, Rector, php-cs-fixer, PHPStan max, PHPUnit + gate coverage 100%
composer rector && composer cs:fix   # applica le correzioni automatiche
ISTAT_INTEGRATION=1 composer test:integration   # test sul servizio reale (lenti, consumano rate limit)
```

I test unitari usano fixture ridotte da risposte reali ISTAT (`tests/Fixtures`) e un client PSR-18 finto:
nessuna chiamata di rete.

## Riferimenti

- [ISTAT – Web service SDMX](https://www.istat.it/classificazioni-e-strumenti/web-services-sdmx/)
- [Guida all'uso delle API ISTAT (onData)](https://ondata.github.io/guida-api-istat/)
- [Specifica SDMX REST](https://github.com/sdmx-twg/sdmx-rest)

## Licenza

GPL-2.0-or-later
