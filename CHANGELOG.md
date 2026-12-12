# Changelog

Tutte le modifiche rilevanti a questo progetto sono documentate in questo file.

Il formato segue [Keep a Changelog](https://keepachangelog.com/it/1.1.0/)
e il progetto aderisce al [Semantic Versioning](https://semver.org/lang/it/).

## [Unreleased]

### Added
- `StructureType::Categorisation` per interrogare i collegamenti tra dataflow e categorie tematiche.
- `docs/INVENTARIO_DATI_ISTAT.md`: inventario di tutti i dataflow (per tema) e di tutte le codelist ISTAT,
  generato da `tools/generate-inventory.php` (`composer inventory`). Non incluso nel pacchetto Composer.
- File `LICENSE` con il testo ufficiale della GNU GPL v2 (licenza dichiarata: `GPL-2.0-or-later`),
  incluso nel pacchetto distribuito.

### Changed
- `.gitattributes` usa una lista di inclusione per il pacchetto distribuito: vengono scaricati solo `src/`,
  `composer.json`, l'eventuale `LICENSE` e la documentazione per l'integrazione (README, CHANGELOG,
  guida agenti, esempi Symfony). Qualsiasi altro file della radice è escluso per default.

### Fixed
- `TerritoryLevel::classify()` riconosce come province i codici `IT1nn` delle province istituite dopo la
  codifica NUTS (Monza e della Brianza, Fermo, Barletta-Andria-Trani, Sud Sardegna, Gallura Nord-Est
  Sardegna, Sulcis Iglesiente): `Territories::provinces()` restituiva 107 province invece di 113 e i loro
  262 comuni non risalivano a provincia e regione.

### Added
- `EXAMPLE_ATECO.md` e `EXAMPLE_COMUNI.md`: integrazione completa in Symfony 8.2 + Doctrine ORM 3
  (entity, import, controller, comando), verificata con i dati reali ISTAT.
- Supporto all'API SDMX REST **v2** (SDMX 3.0, formato SDMX-JSON 2.0), selezionabile con `ClientConfig::$apiVersion`
  (`ApiVersion::V1` default, `ApiVersion::V2`). Le query restano neutre rispetto alla versione: la traduzione
  di path, versioni (`~`, `*`), chiavi, filtri sui periodi (`c[TIME_PERIOD]`) e `detail` avviene nei dialetti
  `V1Dialect`/`V2Dialect`.
- `DataKey::matches()`, `TimePeriod::within()` e `ApiDialectInterface::refine()`: in v2 le dimensioni con più
  codici e la fine del periodo vengono filtrate lato client, perché il servizio ISTAT v2 restituisce una risposta
  vuota per chiavi multiple e ignora `c[TIME_PERIOD]=le:`.
- `ResponseParseException::emptyBody()`: messaggio esplicito per le risposte 200 con corpo vuoto.
- `MediaType` per i formati v2 (`StructureJsonV2`, `DataJsonV2`, `DataCsvV2`, `StructureXmlV3`, `DataXmlV3`).
- `IstatClient`: dataflow, Data Structure Definition, codelist, dati (SDMX-JSON e SDMX-CSV), availableconstraint, query grezze.
- `Territories` e `TerritoryLevel` per comuni, province, regioni e ripartizioni (CL_ITTER107).
- `AtecoCodes` e `AtecoLevel` per la classificazione ATECO 2007 (CL_ATECO_2007).
- Query tipizzate: `StructureQuery`, `DataQuery`, `AvailabilityQuery`, `DataKey`, `ArtefactReference`.
- `RateLimitedHttpClient` (decorator PSR-18) conforme al limite ISTAT di 5 richieste/minuto.
- Gerarchia di eccezioni `IstatApiException`.
- Toolchain QA: Rector, php-cs-fixer, PHPStan max, PHPUnit con gate di coverage al 100%, CI GitHub Actions.
