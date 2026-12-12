<?php

declare(strict_types=1);

/*
 * Esempio d'uso. Esecuzione: php examples/quickstart.php
 * Attenzione: ISTAT consente 5 richieste al minuto per IP e risponde lentamente.
 */

use Istatrestapi\Classification\AtecoLevel;
use Istatrestapi\Classification\TerritoryLevel;
use Istatrestapi\Http\RateLimitedHttpClient;
use Istatrestapi\IstatClient;
use Istatrestapi\Query\DataQuery;
use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

require __DIR__.'/../vendor/autoload.php';

$factory = new Psr17Factory();
$http = new RateLimitedHttpClient(new Psr18Client(HttpClient::create(['timeout' => 600]), $factory, $factory));
$istat = new IstatClient($http, $factory);

// 1. Comuni della provincia di Torino (codice NUTS ITC11)
$territories = $istat->territories();
foreach (array_slice($territories->municipalitiesOf('ITC11'), 0, 5) as $municipality) {
    $region = $territories->ancestorOf($municipality->id, TerritoryLevel::Region);
    printf("%s  %-30s %s\n", $municipality->id, $municipality->name, $region->name ?? '');
}

// 2. Codici ATECO
$ateco = $istat->ateco();
foreach ($ateco->search('cereali') as $code) {
    printf("%-10s %-12s %s\n", AtecoLevel::format($code->id), AtecoLevel::classify($code)->value ?? '-', $code->name);
}

// 3. Popolazione residente in Italia al 1° gennaio (ultimi 3 anni)
$dataflow = $istat->dataflow('22_289_DF_DCIS_POPRES1_1');
$structure = $istat->dataStructureOf($dataflow);
$key = $structure->keyFor(['FREQ' => 'A', 'REF_AREA' => 'IT', 'DATA_TYPE' => 'JAN', 'SEX' => '9', 'AGE' => 'TOTAL', 'MARITAL_STATUS' => '99']);
$dataSet = $istat->data(new DataQuery($dataflow->reference, $key, lastNObservations: 3));
foreach ($dataSet->series as $series) {
    foreach ($series->toArray() as $period => $value) {
        printf("%s: %s\n", $period, number_format($value ?? 0, 0, ',', '.'));
    }
}
