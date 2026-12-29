<?php

declare(strict_types=1);

namespace Accepted\Tests;

use PDO;
use PHPUnit\Framework\TestCase;

final class DatabasesTest extends TestCase
{
    public function testEachServerLetsTheTestsCreateADatabase(): void
    {
        $servers = self::servers();
        $created = [];

        foreach ($servers as $server) {
            self::connect($server)->exec('CREATE DATABASE created');
            $created[] = self::connect(str_replace('/orbel', '/created', $server));
        }

        self::assertSameSize($servers, $created);
    }

    /** @return list<string> */
    private static function servers(): array
    {
        preg_match_all('~\S+://\S+~', (string) getenv('DATABASES'), $addresses);

        return $addresses[0];
    }

    private static function connect(string $server): PDO
    {
        $address = parse_url($server);
        self::assertTrue(isset($address['scheme'], $address['host'], $address['path']));
        $driver = $address['scheme'] === 'mysql' ? 'mysql' : 'pgsql';
        $database = ltrim($address['path'], '/');

        return new PDO(
            "$driver:host={$address['host']};dbname=$database",
            $address['user'] ?? '',
            $address['pass'] ?? '',
        );
    }
}
