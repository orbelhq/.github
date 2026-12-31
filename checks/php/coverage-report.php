<?php

/**
 * Writes one Clover report from the coverage of the tests, and from the lines that a server ran.
 * Usage, from a project: <report> <coverage of the tests> [lines of the server]
 */

declare(strict_types=1);

use SebastianBergmann\CodeCoverage\CodeCoverage;
use SebastianBergmann\CodeCoverage\Data\RawCodeCoverageData;
use SebastianBergmann\CodeCoverage\Driver\Driver;
use SebastianBergmann\CodeCoverage\Driver\Selector;
use SebastianBergmann\CodeCoverage\Filter;
use SebastianBergmann\CodeCoverage\Report\Facade;
use SebastianBergmann\CodeCoverage\Serialization\Merger;
use SebastianBergmann\CodeCoverage\Serialization\Serializer;

require 'vendor/autoload.php';

/** @return array<string, array<int, int>> 1 for a line that ran at least once, and -1 for one that never did */
function linesOfTheServer(string $saved): array
{
    $lines = [];

    foreach (file($saved, FILE_IGNORE_NEW_LINES) as $text) {
        if (!preg_match('~^(src/.+\.php):(\d+):(-?1)$~', $text, $found) || !is_file($found[1])) {
            throw new RuntimeException("The coverage of the server holds a wrong line: {$text}");
        }

        [, $file, $line, $state] = $found;
        $path = getcwd() . "/{$file}";
        $lines[$path][(int) $line] = max((int) $state, $lines[$path][(int) $line] ?? Driver::LINE_NOT_EXECUTED);
    }

    return $lines;
}

/** The library then adds the other lines of a statement of which one line ran, as it does for the tests. */
function saveAsCoverage(string $saved, string $target): void
{
    $lines = linesOfTheServer($saved);

    $filter = new Filter();
    $filter->includeFiles(array_keys($lines));

    $coverage = new CodeCoverage(new Selector()->forLineCoverage($filter), $filter);
    $coverage->excludeUncoveredFiles();
    $coverage->disableAnnotationsForIgnoringCode();
    $coverage->append(RawCodeCoverageData::fromLineCoverage($lines), 'conformance');
    new Serializer()->serialize($target, $coverage);
}

[, $report, $tests] = $argv;
$runs = [$tests];

if (isset($argv[3])) {
    $runs[] = "{$argv[3]}.cov";
    saveAsCoverage($argv[3], $runs[1]);
}

Facade::fromSerializedData(new Merger()->merge($runs))->renderClover($report);
