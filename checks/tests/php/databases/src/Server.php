<?php

declare(strict_types=1);

namespace Databases;

use InvalidArgumentException;
use PDO;

final readonly class Server
{
    private function __construct(
        private string $driver,
        private string $host,
        private int $port,
        private string $user,
        private string $password,
    ) {}

    public static function at(string $address): self
    {
        $pattern = '~^(mysql|postgresql)://(\w+):(\w+)@([\w.]+):(\d+)/\w+$~';

        if (preg_match($pattern, $address, $parts) !== 1) {
            throw new InvalidArgumentException("This is not the address of a server: $address");
        }

        [, $scheme, $user, $password, $host, $port] = $parts;

        return new self($scheme === 'mysql' ? 'mysql' : 'pgsql', $host, (int) $port, $user, $password);
    }

    public function connect(string $database): PDO
    {
        return new PDO(
            "$this->driver:host=$this->host;port=$this->port;dbname=$database",
            $this->user,
            $this->password,
        );
    }
}
