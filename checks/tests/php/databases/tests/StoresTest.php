<?php

declare(strict_types=1);

namespace Databases\Tests;

use Memcached;
use PHPUnit\Framework\TestCase;
use Redis;

final class StoresTest extends TestCase
{
    public function testLetsTheTestsWriteInRedis(): void
    {
        $redis = new Redis();
        $redis->connect(...$this->server('REDIS_URL', 'redis'));
        $redis->set('price', '12');

        self::assertSame('12', $redis->get('price'));
    }

    public function testLetsTheTestsWriteInMemcached(): void
    {
        $memcached = new Memcached();
        $memcached->addServer(...$this->server('MEMCACHED_URL', 'memcached'));
        $memcached->set('price', '12');

        self::assertSame('12', $memcached->get('price'));
    }

    /** @return array{string, int} */
    private function server(string $variable, string $scheme): array
    {
        $address = (string) getenv($variable);
        self::assertStringStartsWith("$scheme://", $address);

        return [(string) parse_url($address, PHP_URL_HOST), (int) parse_url($address, PHP_URL_PORT)];
    }
}
