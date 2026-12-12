<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\CodeQuality\Rector\Class_\PreferPHPUnitThisCallRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
        __DIR__.'/tools',
        __DIR__.'/examples',
    ])
    ->withParallel()
    // Nessun argomento: il target è la versione minima dichiarata in composer.json (8.4).
    ->withPhpSets()
    // Il set "naming" è volutamente disattivo: in una libreria rinominerebbe parametri pubblici
    // (breaking change con i named arguments). instanceOf/if/earlyReturn sono deprecati in Rector 2.9.
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        typeDeclarationDocblocks: true,
        privatization: true,
        phpunitCodeQuality: true,
        phpunitNarrowAsserts: true,
        phpunitMockToStub: true,
    )
    ->withCache(__DIR__.'/build/rector')
    ->withAttributesSets(phpunit: true)
    ->withComposerBased(phpunit: true)
    ->withImportNames(importShortClasses: false, removeUnusedImports: true)
    ->withPHPStanConfigs([__DIR__.'/phpstan.neon'])
    ->withSkip([
        // In conflitto con php-cs-fixer "php_unit_test_case_static_method_calls" (self::assert*), che prevale.
        PreferPHPUnitThisCallRector::class,
    ]);
