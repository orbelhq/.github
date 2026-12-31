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

/** The library then adds the other lines of a statement of which one line ran, as it does for the tests. */
function saveAsCoverage(string $lines, string $target): void
{
    $ran = [];

    foreach (file($lines, FILE_IGNORE_NEW_LINES) as $place) {
        [$file, $line] = explode(':', $place);
        $ran[getcwd() . "/{$file}"][(int) $line] = Driver::LINE_EXECUTED;
    }

    $filter = new Filter();
    $filter->includeFiles(array_keys($ran));

    $coverage = new CodeCoverage(new Selector()->forLineCoverage($filter), $filter);
    $coverage->excludeUncoveredFiles();
    $coverage->disableAnnotationsForIgnoringCode();
    $coverage->append(RawCodeCoverageData::fromLineCoverage($ran), 'conformance');
    new Serializer()->serialize($target, $coverage);
}

[, $report, $tests] = $argv;
$runs = [$tests];

if (isset($argv[3])) {
    $runs[] = "{$argv[3]}.cov";
    saveAsCoverage($argv[3], $runs[1]);
}

Facade::fromSerializedData(new Merger()->merge($runs))->renderClover($report);
