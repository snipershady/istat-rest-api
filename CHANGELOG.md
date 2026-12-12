# Changelog

Tutte le modifiche rilevanti a questo progetto sono documentate in questo file.

Il formato segue [Keep a Changelog](https://keepachangelog.com/it/1.1.0/)
e il progetto aderisce al [Semantic Versioning](https://semver.org/lang/it/).

## [Unreleased]

### Added
- `IstatClient`: dataflow, Data Structure Definition, codelist, dati (SDMX-JSON e SDMX-CSV), availableconstraint, query grezze.
- `Territories` e `TerritoryLevel` per comuni, province, regioni e ripartizioni (CL_ITTER107).
- `AtecoCodes` e `AtecoLevel` per la classificazione ATECO 2007 (CL_ATECO_2007).
- Query tipizzate: `StructureQuery`, `DataQuery`, `AvailabilityQuery`, `DataKey`, `ArtefactReference`.
- `RateLimitedHttpClient` (decorator PSR-18) conforme al limite ISTAT di 5 richieste/minuto.
- Gerarchia di eccezioni `IstatApiException`.
- Toolchain QA: Rector, php-cs-fixer, PHPStan max, PHPUnit con gate di coverage al 100%, CI GitHub Actions.
