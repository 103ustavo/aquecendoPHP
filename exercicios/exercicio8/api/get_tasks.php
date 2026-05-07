<?php
require "database.php";
require "users_functions.php";
require "form_functions.php";
require "config.php";
require "tasks_functions.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$error_message = json_encode('Error getting the tasks');

if (isset($_POST['getAllTasks'])) {
    echo json_encode(getTasksPerPage($connection, $_SESSION['id'], 0, 5)); // padrao: as primeiras 5 tarefas na 1 pagina
} else {
    echo $error_message;
}
