<?php
require "database.php";
require "users_functions.php";
require "form_functions.php";
require "config.php";
require "tasks_functions.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$error_message = json_encode(["error_message" => "Error changing the task title."]);

if (isset($_POST['newTaskTitle']) || isset($_POST['taskID'])) {
    $new_task_title = sanitize($_POST['newTaskTitle']);
    $result = editTaskTitle($connection, $new_task_title, $_POST['taskID']);
    if (!$result) {
        echo $error_message;
    } else {
        echo json_encode(["message" => "task title updated successfully."]);
    }
    // echo json_encode(['New title'=>$new_task_title,'Task ID'=>$_POST['taskID']]);
} else {
    echo $error_message;
}
