<?php
require "database.php";
require "users_functions.php";
require "form_functions.php";
require "config.php";
require "tasks_functions.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$user_tasks = getAllTasks($connection, $_SESSION['id']);
$error_message = json_encode("Error searching the tasks");

if (isset($_POST['searchTaskTitle']) || isset($_POST['filters'])) {
    if (empty(trim($_POST['searchTaskTitle'])) || empty(trim($_POST['filter']))) {
        return $error_message;
    } else {
        $task_title = sanitize($_POST['searchTaskTitle']);
        sleep(2); // tirar isso aqui, era só pra testar o spinner
        $searchTask_result = searchTask($connection, $_SESSION['id'], $task_title,$_POST['filter']);
        if (!$searchTask_result) {
            echo json_encode(['error_result' => 404, 'error_message' => 'none task was found']);
        } else {
            echo json_encode($searchTask_result);
        }
    }
}
return $error_message;
