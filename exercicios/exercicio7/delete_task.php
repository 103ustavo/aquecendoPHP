<?php
require "database.php";
require "users_functions.php";
require "form_functions.php";
require "config.php";
require "tasks.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$user_tasks = getTasks($connection, $_SESSION['id']);

if (isset($_POST['deleteTaskID'])) {
    if (empty(trim($_POST['deleteTaskID']))) {
        return json_encode("Error deleting task");
    } else {
        $task_ID = sanitize($_POST['deleteTaskID']);
        sleep(2); // tirar isso aqui, era só pra testar o spinner
        if (deleteTask($user_tasks, $task_ID, $connection)) {
            echo json_encode(['delete_status' => true, 'task_id' => $task_ID]);
        } else {
            echo json_encode(['delete_status' => false]);
        }
    }
}
return json_encode("An error occured when deleting task.");
