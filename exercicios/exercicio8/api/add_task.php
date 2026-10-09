<?php
require "api.php";
require "form_functions.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

if (isset($_POST['addTaskName'])) {
    if (empty(trim($_POST['addTaskName']))) {
        return json_encode("Error creating new task");
    } else {
        $task_title = sanitize($_POST['addTaskName']);
        return $api->addTask($task_title,$_SESSION['id']) ?: false;
    }
} else {
    return json_encode("An error occured when creating a new task.");
}
