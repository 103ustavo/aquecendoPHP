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
            <h3 class="mb-4">Suas tarefas</h3>
            <div class="d-grid gap-0 row-gap-3 column-gap-3" style="grid-template-columns: repeat(3,1fr); ">
                <?php listTasks($tasks); ?>
            </div>

    </main>
</body>

</html>