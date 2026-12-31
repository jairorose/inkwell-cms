<?php

namespace Database;

class Connection
{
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

        $dsn = match ($params['driver'])
        {
            'pgsql' => "pgsql:host={$params['host']};port={$params['port']};dbname={$params['database']}",
            'mysql' => "mysql:host={$params['host']};port={$params['port']};dbname={$params['database']};charset=utf8mb4",
        };

        $pdo = new \PDO($dsn, $params['user'], $params['password']);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
