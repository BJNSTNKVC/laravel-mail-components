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
        __DIR__.'/src/Components/Button/View/Components/Button.php',
        __DIR__.'/src/Components/Content/View/Components/Content.php',
        __DIR__.'/src/Components/Footer/View/Components/Footer.php',
        __DIR__.'/src/Components/Grid/View/Components/Grid.php',
        __DIR__.'/src/Components/Header/View/Components/Header.php',
        __DIR__.'/src/Components/Hero/View/Components/Hero.php',
        __DIR__.'/src/Components/Image/View/Components/Image.php',
        __DIR__.'/src/Components/Layout/View/Components/Layout.php',
        __DIR__.'/src/Components/NewLine/View/Components/NewLine.php',
        __DIR__.'/src/Components/Subcopy/View/Components/Subcopy.php',
        __DIR__.'/src/Components/Table/View/Components/Table.php',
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
