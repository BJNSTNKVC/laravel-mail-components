<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\StrictArrayParamDimFetchRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withRootFiles()
    ->withSkip([
        '*.blade.php',
        __DIR__.'/src/config/mail_components.php',
        // Laravel's own resolve() takes untyped data, so overrides can't narrow it.
        StrictArrayParamDimFetchRector::class => [__DIR__.'/src/Concerns/FallsBackToConfig.php'],
    ])
    ->withCache(__DIR__.'/build/rector')
    ->withPhpSets()
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
    )
    ->withAttributesSets(phpunit: true)
    ->withImportNames(importShortClasses: false, removeUnusedImports: true);
