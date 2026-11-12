<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude([
        'var',
        'tests/Support/_generated',
    ])
    ->notPath([
        'config/bundles.php',
        'config/reference.php',
    ])
;

return (new PhpCsFixer\Config())
    ->setParallelConfig(
        new PhpCsFixer\Runner\Parallel\ParallelConfig(4, 20)
    )
    ->setRules([
        '@Symfony' => true,

        'new_with_parentheses' => [
            'anonymous_class' => false,
        ],
    ])
    ->setFinder($finder)
    ->setCacheFile(__DIR__.'/var/.php-cs-fixer.cache')
    ;
