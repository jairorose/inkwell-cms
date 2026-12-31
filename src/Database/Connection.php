<?php

namespace Database;

class Connection
{
    private const DEFAULT_DRIVER = 'pgsql';
    private static ?\PDO $pdo = null;

    public static function get(): \PDO
    {
        if (static::$pdo === null)
        {
            static::$pdo = static::connect();
        }

        return static::$pdo;
    }

    private static function connect(): \PDO
    {
        $params = parse_ini_file(__DIR__ . '/database.ini');

        if ($params === false)
        {
            throw new \RuntimeException("Error loading database file");
        }

        $driver = $params['driver'] ?? self::DEFAULT_DRIVER;

        $dsn = match ($driver)
        {
            'pgsql' => "pgsql:host={$params['host']};port={$params['port']};dbname={$params['database']}",
            'mysql' => "mysql:host={$params['host']};port={$params['port']};dbname={$params['database']};charset=utf8mb4",
            default => throw new \RuntimeException(
                "Unsupported database driver in database.ini: '$driver' (use pgsql or mysql)"
            ),
        };

        $pdo = new \PDO($dsn, $params['user'], $params['password']);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
