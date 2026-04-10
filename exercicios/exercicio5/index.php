<?php
require_once "config.php";
require_once "database.php";
require_once "tasks.php";


function runMain(mysqli $connection)
{
    while (true) {
        include "menu.php";
        $tasks = getTasks($connection);
        $option = readline(": ");
        switch ($option) {
            case 1:
                echo "\n" . listTasks($tasks) . "\n";
                break;
            case 2:
                echo "\n" . addTasks($connection) . "\n";
                break;
            case 3:
                echo "\n" . finishTask($tasks, $connection);
                break;
            case 4:
                echo "\n" . deleteTask($tasks, $connection);
                break;
            case 5:
                close_database_connection($connection);
                return false;
        }
    }
}

$connection = create_database_connection($server_name, $username, $password, $database_name);
runMain($connection);