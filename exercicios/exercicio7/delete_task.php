<?php
require "database.php";
require "users_functions.php";
require "config.php";
require "tasks.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$user_tasks = getTasks($connection, $_SESSION['id']);

if (isset($_POST['deleteTaskID'])) {
    $task_ID = $_POST['deleteTaskID'];
    sleep(2);
    if (deleteTask($user_tasks, $task_ID, $connection)) {
        echo json_encode(['delete_status' => true,'task_id'=>$task_ID]);
    } else {
        echo json_encode(['delete_status' => false]);
    }
}
