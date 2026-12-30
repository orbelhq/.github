<?php

/** Writes one Clover report from the .cov files of several runs. Usage, from a project: <report> <file>... */

declare(strict_types=1);

use SebastianBergmann\CodeCoverage\Report\Facade;
use SebastianBergmann\CodeCoverage\Serialization\Merger;

require 'vendor/autoload.php';

$coverage = new Merger()->merge(
    array_slice($argv, 2),
    requireMatchingPhpVersion: false,
    requireMatchingCodeCoverageDriver: false,
);

Facade::fromSerializedData($coverage)->renderClover($argv[1]);
