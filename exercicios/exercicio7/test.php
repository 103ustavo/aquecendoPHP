<?php
require 'tasks.php';
require 'users_functions.php';
require 'database.php';
require 'config.php';

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$email = 'teste@teste.com';
$user = getUser($connection, $email);
$user_id = 5;
// addTasks($connection);
$tasks = getTasks($connection, $user_id);
// print_r(listTasks($tasks,$user_id));
// para criar uma tarefa é preciso criar/associar a um usuario primeiro
// print_r($tasks);
// echo (deleteTask($tasks,1,$connection));
// echo addTasks($connection,"Fazer compras amanhã", 1);
$checked = false;

echo($checked);