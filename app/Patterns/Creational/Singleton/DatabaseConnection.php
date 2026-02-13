<?php

namespace App\Patterns\Creational\Singleton;

use Exception;

class DatabaseConnection
{
    private const MAX_CONNECTIONS = 10;
    private static array $connections = [];

    private string $host;
    private string $database;

    private function __construct(string $host, string $database)
    {
        $this->host = $host;
        $this->database = $database;
    }

    private function __clone() {}

    /**
     * @throws Exception
     */
    public function __wakeup()
    {
        throw new Exception("Deserialization not available");
    }

    public static function getInstance(?string $host = null, ?string $database = null): ?self
    {
        $key = $host . ':' . $database;

        if (isset(self::$connections[$key])) {
            return self::$connections[$key];
        }

        if (self::getInstanceCount() >= self::MAX_CONNECTIONS) {
            return null;
        }

        if ($host === null || $database === null) {
            throw new \InvalidArgumentException("To create a connection, you need a host and a database.");
        }

        $connection = new self($host, $database);
        self::$connections[$key] = $connection;

        return $connection;
    }


    public static function getInstanceCount(): int
    {
        return count(self::$connections);
    }

    public static function resetInstances(): void
    {
        self::$connections = [];
    }
}