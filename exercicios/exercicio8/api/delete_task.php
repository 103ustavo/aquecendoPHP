<?php
require "api.php";
require "form_functions.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

if (isset($_POST['deleteTaskID'])) { // se front-end não mandou nada, back-end não manda nada
    if (empty(trim($_POST['deleteTaskID']))) { // se mandou e está vazio, retorna erro
        return json_encode("Error deleting task");
    } else {
        $task_ID = sanitize($_POST['deleteTaskID']); // tira caracteres especiais
        if ($api->deleteTask($task_ID)) {
            echo json_encode(['delete_status' => true, 'task_id' => $task_ID]);
        } else {
            echo json_encode(['delete_status' => false]);
        }
    }
} else {
    echo json_encode("Nothing.");
}
