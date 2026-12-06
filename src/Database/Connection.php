<?php

namespace Database;

class Connection
{
    private static $connection;

    public function connect()
    {
        $parameters = parse_ini_file("database.ini");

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

    public static function get()
    {
        if (null === static::$connection)
        {
            static::$connection = new static();
        }

        return static::$connection;
    }
}