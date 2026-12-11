<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
    ])
    ->withRootFiles()
    ->withSkip([
        '*.blade.php',
        __DIR__.'/src/Console/Commands/PublishesComponents.php',
        __DIR__.'/src/Console/Commands/RestoresComponents.php',
        __DIR__.'/src/Helpers/Publisher.php',
        __DIR__.'/src/MailComponentsServiceProvider.php',
        __DIR__.'/src/View/Components/Mail/Button.php',
        __DIR__.'/src/View/Components/Mail/Content.php',
        __DIR__.'/src/View/Components/Mail/Footer.php',
        __DIR__.'/src/View/Components/Mail/Grid.php',
        __DIR__.'/src/View/Components/Mail/Header.php',
        __DIR__.'/src/View/Components/Mail/Hero.php',
        __DIR__.'/src/View/Components/Mail/Image.php',
        __DIR__.'/src/View/Components/Mail/Layout.php',
        __DIR__.'/src/View/Components/Mail/NewLine.php',
        __DIR__.'/src/View/Components/Mail/Subcopy.php',
        __DIR__.'/src/View/Components/Mail/Table.php',
        __DIR__.'/src/config/mail_components.php',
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
