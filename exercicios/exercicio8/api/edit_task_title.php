<?php
require "api.php";
require "form_functions.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

if (isset($_POST['newTaskTitle']) || isset($_POST['taskID'])) json_encode(["error_message" => "Error changing the task title."]);

$new_task_title = sanitize($_POST['newTaskTitle']);
$result = $api->editTaskTitle($new_task_title,$_POST['taskID']);

if ($result) echo json_encode(["message" => "task title updated successfully."]);
else json_encode(["message" => "Task title not updated due to an error."]);