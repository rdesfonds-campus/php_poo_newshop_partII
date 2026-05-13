<?php
// ============================================================
//  C12 — PHP-CS-Fixer : style PSR-12
//  Lance avec : ./vendor/bin/php-cs-fixer fix src/ --diff
// ============================================================

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__ . '/src')
    ->name('*.php');

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12'                   => true,   // standard PSR-12 complet
        'array_syntax'             => ['syntax' => 'short'],  // [] au lieu de array()
        'no_unused_imports'        => true,
        'ordered_imports'          => ['sort_algorithm' => 'alpha'],
        'single_quote'             => true,   // apostrophes simples si possible
        'trailing_comma_in_multiline' => true,
    ])
    ->setFinder($finder);
