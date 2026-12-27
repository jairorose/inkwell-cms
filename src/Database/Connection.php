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
        $parameters = parse_ini_file(__DIR__ . '/database.ini');

        if ($parameters === false)
        {
            throw new \Exception("Error loading database file");
        }

        $connectionString = sprintf("pgsql:host=%s;port=%s;dbname=%s;user=%s;password=%s",
            $parameters["host"],
            $parameters["port"],
            $parameters["database"],
            $parameters["user"],
            $parameters["password"]);

        $pdo = new \PDO($connectionString);
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        return $pdo;
    }
}
