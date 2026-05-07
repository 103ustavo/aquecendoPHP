<?php

function createConnectionDB(string $server_name, string $username, string $password, string $database_name) : mysqli|false
{
    try {
        return mysqli_connect($server_name, $username, $password, $database_name);
    } catch (\Throwable $error) {
        die("\n\e[1;31m" . $error . "\e[0m");
    }
}

function showResultsDB(mysqli $connection, string $query) : array|false
{
    $result = mysqli_query($connection, $query);
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        return false;
    }
}

function closeConnectionDB(mysqli $connection): true
{
    return mysqli_close($connection) ? true : die("\n\e[1;31mConnection failed to close:\e[0m\n");
}