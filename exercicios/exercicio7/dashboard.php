<?php
require "database.php";
require "config.php";
require "users_functions.php";
require "tasks.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:login.php") : ""; // se não possui sessão, redireciona pro login 

$connection = createConnectionDB($server_name, $username, $password, $database_name);
$tasks = getTasks($connection, $_SESSION['id']);

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Dashboard</title>
    <?php require 'components/head.php'; ?>
</head>

<body class=" vsc-initialized">
    <?php include 'components/header.php'; ?>

    <main class="container">
        <h1 class="display-3 text-start">Bem-vindo ao sistema <?php echo $_SESSION['name']; ?>!</h1>
        <div class="tasks my-5">
            <div class="mb-4 d-flex gap-3 align-items-center">
                <h3>Suas tarefas</h3>
                <button class="btn btn-primary d-inline-flex align-items-center" type="button" data-bs-toggle="modal" data-bs-target="#addTask">
                    Add task
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2" />
                    </svg>
                </button>
                <?php require "components/modal_addTask.php";?>
            </div>

            <div class="d-grid gap-0 row-gap-3 column-gap-3" style="grid-template-columns: repeat(3,1fr); ">
                <?php listTasks($tasks); ?>
            </div>
        </div>
    </main>
</body>

</html>