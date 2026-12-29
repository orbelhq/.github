<?php

/** Saves the lines of the core that the witness runs, in FrankenPHP. PHP reads this file before the others. */

declare(strict_types=1);

namespace Orbel\Checks {
    use FilesystemIterator;
    use RecursiveDirectoryIterator;
    use RecursiveIteratorIterator;
    use SebastianBergmann\CodeCoverage\CodeCoverage;
    use SebastianBergmann\CodeCoverage\Driver\Selector;
    use SebastianBergmann\CodeCoverage\Filter;
    use SebastianBergmann\CodeCoverage\Serialization\Serializer;

    use function pcov\start;
    use function pcov\stop;

    const CORE = '/vendor/orbel/framework/src/';

    /** @return list<string> */
    function filesOfTheCore(): array
    {
        $used = array_find(get_included_files(), static fn(string $file): bool => str_contains($file, CORE));

        if ($used === null) {
            return [];
        }

        $folder = strstr($used, CORE, before_needle: true) . CORE;
        $files = new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS);

        return array_map(strval(...), iterator_to_array(new RecursiveIteratorIterator($files), preserve_keys: false));
    }

    function saveCoverage(): void
    {
        stop();
        $files = filesOfTheCore();

        if ($files !== []) {
            saveLines($files);
        }

        start();
    }

    /** @param list<string> $files */
    function saveLines(array $files): void
    {
        require_once '/library/vendor/autoload.php';

        $filter = new Filter();
        $filter->includeFiles($files);

        $coverage = new CodeCoverage(new Selector()->forLineCoverage($filter), $filter);
        $coverage->excludeUncoveredFiles();
        $coverage->disableAnnotationsForIgnoringCode();
        $coverage->cacheStaticAnalysis('/tmp/static-analysis');

        // PCOV still holds the lines that ran before: this start only lets the library read them.
        $coverage->start('conformance');
        $coverage->stop();

        // A server that is killed while it writes leaves no file cut short.
        $file = '/coverage/' . bin2hex(random_bytes(8));
        new Serializer()->serialize("{$file}.part", $coverage);
        rename("{$file}.part", "{$file}.cov");
    }

    // The shutdown function of the core counts too: this one comes after it.
    register_shutdown_function(static fn() => register_shutdown_function(saveCoverage(...)));
    start();
}

namespace Orbel\Http\Server {
    use function Orbel\Checks\saveCoverage;

    /** The common tests kill the servers: nothing waits for the end of the process. */
    function frankenphp_handle_request(callable $serve): bool
    {
        return \frankenphp_handle_request(static function () use ($serve): void {
            $serve();
            saveCoverage();
        });
    }
}

namespace Orbel\Console {
    use function Orbel\Checks\saveCoverage;

    /** The server takes the place of the process of serve, which has no other end. */
    function pcntl_exec(string $path, array $arguments, array $environment): bool
    {
        saveCoverage();

        return \pcntl_exec($path, $arguments, $environment);
    }
}
