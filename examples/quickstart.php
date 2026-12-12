<?php

declare(strict_types=1);

/*
 * Esempio d'uso con API v1 e v2. Esecuzione: php examples/quickstart.php
 *
 * Attenzione: ISTAT consente 5 richieste al minuto per IP (oltre, blocco di 1-2 giorni)
 * e alcune risposte richiedono minuti. Questo script esegue 7 richieste: il rate limiter
 * condiviso inserisce le attese necessarie, quindi l'esecuzione completa richiede diversi minuti.
 */

use Istatrestapi\Api\ApiVersion;
use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Classification\TerritoryLevel;
use Istatrestapi\Config\ClientConfig;
use Istatrestapi\Http\RateLimitedHttpClient;
use Istatrestapi\IstatClient;
use Istatrestapi\Query\DataKey;
use Istatrestapi\Query\DataQuery;
use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

require __DIR__.'/../vendor/autoload.php';

$factory = new Psr17Factory();

// Un solo rate limiter per entrambi i client: il limite ISTAT è per IP, non per versione dell'API.
$http = new RateLimitedHttpClient(new Psr18Client(HttpClient::create(['timeout' => 600]), $factory, $factory));

$istat = new IstatClient($http, $factory);                                                     // API v1 (default)
$istatV2 = new IstatClient($http, $factory, new ClientConfig(apiVersion: ApiVersion::V2));    // API v2

// ---------------------------------------------------------------------------------------------
// API v1
// ---------------------------------------------------------------------------------------------

echo "== v1: comuni della provincia di Torino (ITC11)\n";
$territories = $istat->territories();
foreach (array_slice($territories->municipalitiesOf('ITC11'), 0, 5) as $municipality) {
    $region = $territories->ancestorOf($municipality->id, TerritoryLevel::Region);
    printf("%s  %-30s %s\n", $municipality->id, $municipality->name, $region->name ?? '');
}

echo "\n== v1: codici ATECO che contengono \"cereali\"\n";
$ateco = $istat->ateco();
foreach ($ateco->search('cereali') as $code) {
    printf("%-10s %-12s %s\n", AtecoLevel::format($code->id), AtecoLevel::classify($code)->value ?? '-', $code->name);
}

echo "\n== v1: popolazione residente in Italia al 1° gennaio (ultimi 3 anni)\n";
$dataflow = $istat->dataflow('22_289_DF_DCIS_POPRES1_1');
$structure = $istat->dataStructureOf($dataflow);
// keyFor() costruisce la chiave nell'ordine delle dimensioni della DSD; quelle omesse restano wildcard.
$key = $structure->keyFor(['FREQ' => 'A', 'REF_AREA' => 'IT', 'DATA_TYPE' => 'JAN', 'SEX' => '9', 'AGE' => 'TOTAL', 'MARITAL_STATUS' => '99']);
$dataSet = $istat->data(new DataQuery($dataflow->reference, $key, lastNObservations: 3));
foreach ($dataSet->series as $series) {
    foreach ($series->toArray() as $period => $value) {
        printf("%s: %s\n", $period, number_format($value ?? 0, 0, ',', '.'));
    }
}

// ---------------------------------------------------------------------------------------------
// API v2: stessi metodi e stesse query, cambia solo la configurazione del client
// ---------------------------------------------------------------------------------------------

echo "\n== v2: sezioni ATECO con nome italiano e inglese\n";
// In SDMX-JSON 2.0 ogni codice contiene i nomi in tutte le lingue: nameIn() sceglie quella voluta.
foreach ($istatV2->ateco()->sections() as $section) {
    printf("%-2s %-55s %s\n", $section->id, $section->nameIn('it'), $section->nameIn('en'));
}

echo "\n== v2: popolazione di Italia e Piemonte, maschi e femmine, 2023-2025\n";
// La query è identica alla v1 e dà lo stesso risultato. Il servizio ISTAT v2 però non accetta chiavi
// multi-valore e ignora la fine del periodo: la libreria richiede "A.*.JAN.*.TOTAL.99" con
// c[TIME_PERIOD]=ge:2023 e poi tiene solo IT/ITC1, maschi/femmine, fino al 2025 (vedi V2Dialect).
$query = new DataQuery(
    $istatV2->reference('22_289_DF_DCIS_POPRES1_1'),
    DataKey::fromString('A.IT+ITC1.JAN.1+2.TOTAL.99'),
    startPeriod: '2023',
    endPeriod: '2025',
);
echo 'URL: ', $istatV2->uriFor($query), "\n";
foreach ($istatV2->data($query)->series as $series) {
    printf(
        "%-10s %-8s %s\n",
        $series->dimension('REF_AREA')->name ?? '',
        $series->dimension('SEX')->name ?? '',
        implode('  ', array_map(
            static fn (string $period, ?float $value): string => $period.'='.number_format($value ?? 0, 0, ',', '.'),
            array_keys($series->toArray()),
            $series->toArray(),
        )),
    );
}
