<?php
require "api.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

if (isset($_POST['getAllTasks'])) json_encode('Error getting the tasks');
else echo json_encode($api->getTasksPerPage($_SESSION['id'], 0, 5)); // padrao: as primeiras 5 tarefas na 1 pagina
