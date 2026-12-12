<?php

declare(strict_types=1);

/**
 * Gate di coverage: fallisce se metodi, statement, condizioni o elementi non sono coperti al 100%.
 *
 * Uso: php tools/check-coverage.php build/clover.xml
 */
$file = $argv[1] ?? 'build/clover.xml';
$xml = is_file($file) ? simplexml_load_file($file) : false;
if (false === $xml) {
    fwrite(\STDERR, "Clover non trovato o non leggibile: {$file}\n");
    exit(1);
}

$metrics = $xml->xpath('/coverage/project/metrics')[0] ?? null;
if (null === $metrics) {
    fwrite(\STDERR, "Metriche di progetto assenti in {$file}\n");
    exit(1);
}

$failed = false;
foreach (['methods', 'statements', 'conditionals', 'elements'] as $metric) {
    $total = (int) $metrics[$metric];
    $covered = (int) $metrics['covered'.$metric];
    printf("%-13s %d/%d\n", $metric, $covered, $total);
    $failed = $failed || $covered !== $total;
}

if (!$failed) {
    echo "Coverage 100%\n";
    exit(0);
}

foreach ($xml->xpath('//file/line[@count="0"]') ?? [] as $line) {
    $fileNode = $line->xpath('..')[0] ?? null;
    printf("  %s:%s (%s %s)\n", $fileNode['name'] ?? '?', $line['num'], $line['type'], $line['name'] ?? '');
}

fwrite(\STDERR, "Coverage inferiore al 100%\n");
exit(1);
