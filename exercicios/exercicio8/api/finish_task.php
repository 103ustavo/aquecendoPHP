<?php
require "api.php";
require "form_functions.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$user_tasks = $api->getAllTasks($_SESSION['id']);
$error_message = json_encode("Error finishing the tasks");
$tasksToCheck = [];

if (!isset($_POST['tasksToCheck'])) echo json_encode("Please send valid tasks to check");
if (empty(trim($_POST['tasksToCheck']))) echo json_encode("Empty tasks sent");

$objectToArray = json_decode($_POST['tasksToCheck']);

foreach ($objectToArray as $i) {
    $tasksToCheck[] = get_object_vars($i);
}
foreach ($tasksToCheck as $task) {
    $api->finishTask($task['taskID'], $_SESSION['id'], $task['checked']);
}

echo json_encode(count($tasksToCheck) . ": tasks updated");
