<?php

function create_db_connection(string $server_name, string $username, string $password, string $database_name)
{
    try {
        return mysqli_connect($server_name, $username, $password, $database_name);
    } catch (\Throwable $error) {
        die("\n\e[1;31m" . $error . "\e[0m");
    }
}

function show_db_results(mysqli $connection, string $query)
{
    $result = mysqli_query($connection, $query);
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        return 0;
    }
}

function close_db_connection(mysqli $connection)
{
    if (mysqli_close($connection)) {
        return "\n\e[1;32mConnection closed successfully.\e[0m\n";
    } else {
        die("\n\e[1;31mConnection failed to close:\e[0m\n");
    }
}