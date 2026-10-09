<?php

class Database
{
    static function createConnectionDB(string $server_name, string $username, string $password, string $database_name): mysqli|false
    {
        return new mysqli($server_name, $username, $password, $database_name);
    }

    static function showResultsDB(mysqli $connection, string $query): \mysqli_result|bool
    {
        return $connection->query($query, MYSQLI_ASSOC);
    }
    static function closeConnectionDB(mysqli $connection)
    {
        return $connection->close();
    }
}