<?php

declare(strict_types=1);

namespace Databases\Tests;

use Databases\Server;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class ServerTest extends TestCase
{
    #[TestWith([1, 'mysql'])]
    #[TestWith([2, 'postgresql'])]
    public function testLetsTheTestsCreateADatabase(int $position, string $scheme): void
    {
        $address = explode(' ', (string) getenv('DATABASES'))[$position] ?? '';
        self::assertStringStartsWith("$scheme://", $address);

        $server = Server::at($address);
        $server->connect('orbel')->exec('CREATE DATABASE created');

        self::assertSame(0, $server->connect('created')->exec('CREATE TABLE prices (amount INTEGER)'));
    }

    public function testRefusesAnAddressWithoutAServer(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Server::at('sqlite:');
    }
}
