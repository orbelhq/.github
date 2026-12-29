<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$project = (string) getcwd();

return (new Config())
    ->setParallelConfig(ParallelConfigFactory::detect())
    ->setRiskyAllowed(true)
    ->setUsingCache(false)
    ->setFinder(Finder::create()->in($project)->exclude('vendor')->ignoreVCSIgnored(is_file($project . '/.gitignore')))
    ->setRules([
        '@PER-CS' => true,
        '@PER-CS:risky' => true,
        '@PHP8x5Migration' => true,
        '@PHP8x5Migration:risky' => true,
        'blank_line_before_statement' => [
            'statements' => ['return', 'throw', 'try', 'if', 'foreach', 'for', 'while', 'switch'],
        ],
        'declare_strict_types' => true,
        'fully_qualified_strict_types' => ['import_symbols' => true],
        'global_namespace_import' => [
            'import_classes' => true,
            'import_constants' => false,
            'import_functions' => false,
        ],
        'no_extra_blank_lines' => true,
        'no_superfluous_phpdoc_tags' => ['remove_inheritdoc' => true],
        'no_unused_imports' => true,
        'no_useless_else' => true,
        'ordered_imports' => true,
        'phpdoc_trim' => true,
        'strict_comparison' => true,
        'strict_param' => true,
    ]);
