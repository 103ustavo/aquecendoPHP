<?php
require "database.php";
require "users_functions.php";
require "form_functions.php";
require "config.php";
require "tasks_functions.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$connection = createConnectionDB($server_name, $username, $password, $database_name);

if (isset($_POST['addTaskName'])) {
    if (empty(trim($_POST['addTaskName']))) {
        return json_encode("Error creating new task");
    } else {
        $task_title = sanitize($_POST['addTaskName']);
        sleep(2); // tirar isso aqui, era só pra testar o spinner
        $addTask_status = addTasks($connection, $task_title, $_SESSION['id']);
        if (!$addTask_status) {
            echo json_encode(['error_addTask' => mysqli_error($connection)]);
        } else {
            echo $addTask_status;
        }
    }
}
return json_encode("An error occured when creating a new task.");