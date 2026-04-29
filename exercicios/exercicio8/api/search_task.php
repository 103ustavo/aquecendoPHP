<?php
require "database.php";
require "users_functions.php";
require "form_functions.php";
require "config.php";
require "tasks_functions.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$user_tasks = getTasks($connection, $_SESSION['id']);
$error_message = json_encode("Error searching the tasks");

if (isset($_POST['searchTaskTitle'])) {
    if (empty(trim($_POST['searchTaskTitle']))) {
        return json_encode("Error searching task");
    } else {
        $task_title = sanitize($_POST['searchTaskTitle']);
        sleep(2); // tirar isso aqui, era só pra testar o spinner
        $searchTask_status = searchTask($connection, $_SESSION['id'], $task_title);
        if (!$searchTask_status) {
            // echo json_encode(['error_searchTask' => mysqli_error($connection)]);
            echo json_encode(['error_status' => 404, 'error_message' => 'none task was found']);
        } else {
            echo json_encode($searchTask_status);
        }
    }
}
return json_encode("An error occured when searching the task.");
