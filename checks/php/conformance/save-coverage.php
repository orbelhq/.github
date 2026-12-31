<?php

/**
 * Saves the lines of the core, or of a package, that the witness runs, in FrankenPHP.
 * PHP reads this file before the others.
 */

declare(strict_types=1);

namespace Orbel\Checks {
    use RuntimeException;

    use function pcov\collect;
    use function pcov\start;
    use function pcov\stop;

    /** PCOV gives nothing when no new line ran since the last time: most requests of a busy server save nothing. */
    function saveCoverage(): void
    {
        stop();
        $lines = collect();

        if ($lines !== []) {
            saveLines($lines);
        }

        start();
    }

    /** @param array<string, array<int, int>> $lines 1 for a line that ran, and -1 for one that did not */
    function saveLines(array $lines): void
    {
        $text = '';

        foreach ($lines as $path => $states) {
            $file = preg_replace('~^.*?/vendor/[^/]+/[^/]+/~', '', $path);

            foreach ($states as $line => $state) {
                $text .= "{$file}:{$line}:{$state}\n";
            }
        }

        // A server that is killed while it writes leaves no file cut short.
        $target = '/coverage/' . bin2hex(random_bytes(8));

        if (file_put_contents("{$target}.part", $text) !== strlen($text)) {
            throw new RuntimeException('The coverage is not saved: the disk is probably full.');
        }

        rename("{$target}.part", "{$target}.lines");
    }

    // The shutdown function of the core counts too: this one comes after it.
    register_shutdown_function(static fn() => register_shutdown_function(saveCoverage(...)));
    start();
}

namespace Orbel\Http\Server {
    use function Orbel\Checks\saveCoverage;

    /**
     * The common tests kill the servers: nothing waits for the end of the process.
     * The lines of the start take long to save. No request must wait for them, because some tests measure its time.
     */
    function frankenphp_handle_request(callable $serve): bool
    {
        saveCoverage();

        return \frankenphp_handle_request(static function () use ($serve): void {
            $serve();
            saveCoverage();
        });
    }

    /** A test may kill the server as soon as it has its answer: the lines are saved before. */
    function fastcgi_finish_request(): bool
    {
        saveCoverage();

        return \fastcgi_finish_request();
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

namespace Orbel\Console\Process {
    /** A program that lacks the shared memory starts again in the same process: it has no other end either. */
    function pcntl_exec(string $path, array $arguments, array $environment): bool
    {
        return \Orbel\Console\pcntl_exec($path, $arguments, $environment);
    }
}
