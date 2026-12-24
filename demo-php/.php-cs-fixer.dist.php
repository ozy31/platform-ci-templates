<?php

declare(strict_types=1);

// Coding standard checked by php-service-ci (vendor/bin/php-cs-fixer check).
// Fix locally with: vendor/bin/php-cs-fixer fix
return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS2.0' => true,
        '@PHP84Migration' => true,
        'declare_strict_types' => true,
        'strict_comparison' => true,
        'no_unused_imports' => true,
        'ordered_imports' => true,
        'final_class' => true,
    ])
    ->setFinder(PhpCsFixer\Finder::create()->in(['src', 'tests', 'public']))
    ->setCacheFile('.php-cs-fixer.cache');
