<?php

declare(strict_types=1);

/**
 * Genera l'inventario dei dati ISTAT accessibili via SDMX: tutte le codelist e tutti i dataflow,
 * raggruppati per tema secondo i category scheme ISTAT.
 *
 * Uso: composer inventory
 *      php tools/generate-inventory.php [file di output]   (default: docs/INVENTARIO_DATI_ISTAT.md)
 *
 * Esegue 4 richieste all'API ISTAT tramite RateLimitedHttpClient. I tempi variano molto:
 * l'elenco dei dataflow ha richiesto da 20 secondi a 2,5 minuti nelle prove.
 */

use Istatrestapi\Http\RateLimitedHttpClient;
use Istatrestapi\IstatClient;
use Istatrestapi\Json\JsonNode;
use Istatrestapi\Model\Codelist;
use Istatrestapi\Model\Dataflow;
use Istatrestapi\Parser\StructureParser;
use Istatrestapi\Query\StructureDetail;
use Istatrestapi\Query\StructureQuery;
use Istatrestapi\Query\StructureType;
use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

require __DIR__.'/../vendor/autoload.php';

/**
 * Nomi delle categorie per percorso completo, es. "POP.POP_POPULATION" => "Popolazione".
 *
 * @param list<JsonNode> $categories
 *
 * @return array<string, string>
 */
function inventoryCategoryNames(string $prefix, array $categories): array
{
    $names = [];
    foreach ($categories as $category) {
        $path = $prefix.'.'.$category->string('id');
        $names[$path] = $category->string('name');
        $names = [...$names, ...inventoryCategoryNames($path, $category->list('categories'))];
    }

    return $names;
}

function inventoryCell(string $text): string
{
    return str_replace('|', '\|', trim((string) preg_replace('/\s+/', ' ', $text)));
}

function inventoryDataflowRow(Dataflow $dataflow): string
{
    return sprintf('| `%s` | %s | `%s` |', $dataflow->id(), inventoryCell($dataflow->name), $dataflow->structure->id ?? '-');
}

/**
 * @param array<string, Dataflow>                           $dataflows     per id
 * @param list<Codelist>                                    $codelists
 * @param array<string, string>                             $schemeNames   per id di schema
 * @param array<string, string>                             $categoryNames
 * @param array<string, array<string, array<string, true>>> $tree          schema => categoria => dataflow
 *
 * @return list<string>
 */
function inventoryMarkdown(array $dataflows, array $codelists, array $schemeNames, array $categoryNames, array $tree): array
{
    $categorised = [];
    $schemeCounts = [];
    foreach ($tree as $scheme => $categories) {
        $ids = [];
        foreach ($categories as $members) {
            $ids = [...$ids, ...$members];
        }

        $schemeCounts[$scheme] = count($ids);
        $categorised = [...$categorised, ...$ids];
    }

    arsort($schemeCounts);
    $uncategorised = array_diff_key($dataflows, $categorised);
    ksort($uncategorised);
    $structures = array_unique(array_map(static fn (Dataflow $dataflow): string => $dataflow->structure->id ?? '-', $dataflows));

    $lines = [
        '# Inventario dei dati ISTAT accessibili via SDMX',
        '',
        sprintf('Generato il %s da `https://esploradati.istat.it/SDMXWS/rest` (agenzia `IT1`, API v1) con `composer inventory`.', date('Y-m-d')),
        '',
        sprintf('- **%d dataflow** (insiemi di dati statistici) basati su %d strutture dati (DSD)', count($dataflows), count($structures)),
        sprintf('- **%d codelist** (liste di codici)', count($codelists)),
        sprintf('- **%d schemi tematici**; %d dataflow non sono classificati in alcun tema', count($tree), count($uncategorised)),
        '',
        'Uso con la libreria: un dataflow si interroga con `$istat->dataflow(\'ID\')` e `$istat->data(new DataQuery(...))`,',
        'una codelist con `$istat->codelist(\'ID\')`. Gli elenchi cambiano nel tempo: rigenera il file con `composer inventory`.',
        '',
        '## Indice',
        '',
        '1. [Riepilogo per tema](#riepilogo-per-tema)',
        '2. [Codelist](#codelist)',
        '3. [Dataflow per tema](#dataflow-per-tema)',
        '4. [Dataflow non classificati](#dataflow-non-classificati)',
        '',
        '## Riepilogo per tema',
        '',
        'Un dataflow può comparire in più temi. Lo schema "Single Exit Point" (`SEP`) è il punto di pubblicazione unico',
        'di ISTAT e ripete i dataflow degli altri temi.',
        '',
        '| Tema | Schema | Dataflow | Sottotemi |',
        '|---|---|---|---|',
    ];
    foreach ($schemeCounts as $scheme => $count) {
        $lines[] = sprintf('| %s | `%s` | %d | %d |', inventoryCell($schemeNames[$scheme] ?? $scheme), $scheme, $count, count($tree[$scheme]));
    }

    $lines = [...$lines, '', '## Codelist', '', '| ID | Nome | Versione |', '|---|---|---|'];
    usort($codelists, static fn (Codelist $a, Codelist $b): int => strcmp($a->reference->id, $b->reference->id));
    foreach ($codelists as $codelist) {
        $lines[] = sprintf('| `%s` | %s | %s |', $codelist->reference->id, inventoryCell($codelist->name), $codelist->reference->version);
    }

    $lines = [...$lines, '', '## Dataflow per tema', ''];
    foreach (array_keys($schemeCounts) as $scheme) {
        $lines[] = sprintf('### %s (`%s`): %d dataflow', inventoryCell($schemeNames[$scheme] ?? $scheme), $scheme, $schemeCounts[$scheme]);
        $lines[] = '';
        foreach ($tree[$scheme] as $category => $members) {
            $lines = [...$lines, '#### '.inventoryCell($categoryNames[$category] ?? $category), '', '| Dataflow | Nome | Struttura (DSD) |', '|---|---|---|'];
            $ids = array_keys($members);
            sort($ids);
            foreach ($ids as $id) {
                $lines[] = inventoryDataflowRow($dataflows[$id]);
            }

            $lines[] = '';
        }
    }

    $lines = [...$lines, '## Dataflow non classificati', '', '| Dataflow | Nome | Struttura (DSD) |', '|---|---|---|'];
    foreach ($uncategorised as $dataflow) {
        $lines[] = inventoryDataflowRow($dataflow);
    }

    return $lines;
}

$output = $argv[1] ?? __DIR__.'/../docs/INVENTARIO_DATI_ISTAT.md';
$factory = new Psr17Factory();
$http = new RateLimitedHttpClient(new Psr18Client(HttpClient::create(['timeout' => 600, 'max_duration' => 900]), $factory, $factory));
$istat = new IstatClient($http, $factory);
$parser = new StructureParser();

fwrite(\STDERR, "1/4 dataflow (può richiedere alcuni minuti)...\n");
$dataflows = [];
foreach ($istat->dataflows() as $dataflow) {
    $dataflows[$dataflow->id()] = $dataflow;
}

fwrite(\STDERR, "2/4 codelist...\n");
$codelists = $parser->parseCodelists($istat->raw(new StructureQuery(StructureType::Codelist, $istat->reference('all'), StructureDetail::AllStubs)));

fwrite(\STDERR, "3/4 category scheme...\n");
$schemeNames = [];
$categoryNames = [];
foreach (JsonNode::decode($istat->raw(new StructureQuery(StructureType::CategoryScheme, $istat->reference('all'))))->get('data')->list('categorySchemes') as $scheme) {
    $id = $scheme->string('id');
    $schemeNames[$id] = $scheme->string('name');
    $categoryNames = [...$categoryNames, ...inventoryCategoryNames($id, $scheme->list('categories'))];
}

fwrite(\STDERR, "4/4 categorisation...\n");
$tree = [];
foreach (JsonNode::decode($istat->raw(new StructureQuery(StructureType::Categorisation, $istat->reference('all'))))->get('data')->list('categorisations') as $categorisation) {
    $source = $categorisation->optionalString('source') ?? '';
    $target = $categorisation->optionalString('target') ?? '';
    if (1 !== preg_match('/Dataflow=[^:]+:([^(]+)\(/', $source, $dataflow) || 1 !== preg_match('/Category=IT1:([^(]+)\([^)]*\)\.([^.]+)/', $target, $category)) {
        continue;
    }

    if (isset($dataflows[$dataflow[1]])) {
        // Raggruppamento per categoria di primo livello dello schema.
        $tree[$category[1]][$category[1].'.'.$category[2]][$dataflow[1]] = true;
    }
}

$markdown = implode("\n", inventoryMarkdown($dataflows, $codelists, $schemeNames, $categoryNames, $tree))."\n";
if (false === file_put_contents($output, $markdown)) {
    fwrite(\STDERR, "Impossibile scrivere {$output}\n");
    exit(1);
}

fwrite(\STDERR, sprintf("Scritto %s: %d dataflow, %d codelist, %d temi.\n", $output, count($dataflows), count($codelists), count($tree)));
