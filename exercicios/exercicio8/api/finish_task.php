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
$error_message = json_encode("Error finishing the tasks");
$tasksToCheck = [];

if (isset($_POST['tasksToCheck'])) { //
    if (empty(trim($_POST['tasksToCheck']))) {
        return $error_message;
    } else {
        $objectToArray = json_decode($_POST['tasksToCheck']);
        foreach ($objectToArray as $i) {
            $tasksToCheck[] = get_object_vars($i);
        }
        sleep(2); // tirar isso aqui, era só pra testar o spinner
        foreach ($tasksToCheck as $task) {
            finishTask($task['taskID'], $_SESSION['id'], $task['checked'], $user_tasks, $connection);
        }
        echo json_encode(count($tasksToCheck) . ": tasks updated");
    }
}
return $error_message;
