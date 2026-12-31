<?php

declare(strict_types=1);

use ShipMonk\ComposerDependencyAnalyser\Config\Configuration;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;

$composer = json_decode((string) file_get_contents('composer.json'), associative: true, flags: JSON_THROW_ON_ERROR);
$configuration = new Configuration();

if (($composer['type'] ?? '') !== 'orbel-package') {
    return $configuration;
}

$optional = array_keys(array_intersect_key($composer['suggest'] ?? [], $composer['require-dev'] ?? []));
$libraries = array_filter($optional, static fn(string $name): bool => str_contains($name, '/'));

// A project installs such a library only for the feature that needs it, and the tests of the package always have it.
return $configuration
    ->disableReportingUnmatchedIgnores()
    ->ignoreErrorsOnPackages($libraries, [ErrorType::DEV_DEPENDENCY_IN_PROD]);
