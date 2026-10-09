<?php
require "api.php";
require "form_functions.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login

$user_tasks = $api->getAllTasks($_SESSION['id']);

if (!isset($_POST['searchTaskTitle']) || !isset($_POST['filter'])) echo json_encode("Please send valid data");
if (empty(trim($_POST['searchTaskTitle'])) || empty(trim($_POST['filter']))) echo json_encode("Error searching the tasks");

$task_title = sanitize($_POST['searchTaskTitle']);
$result = $api->searchTask($_SESSION['id'], $task_title, $_POST['filter']);
echo $result ? json_encode($result) : json_encode(['error_result' => 404, 'error_message' => 'none task was found']);
