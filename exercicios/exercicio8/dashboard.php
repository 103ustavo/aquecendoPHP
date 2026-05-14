<?php
require "api/database.php";
require "api/config.php";
require "api/users_functions.php";
require "api/tasks_functions.php";

session_start(['name' => 'User-Session']);
!checkSession() ? header("location:index.php") : ""; // se não possui sessão, redireciona pro login 

$tab_title = "Dashboard";
$connection = createConnectionDB($server_name, $username, $password, $database_name);

$tasks_per_page = 5;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1; // transforma o param "page" de string para int, se não tiver é 
$start_from = (abs($page) - 1) * $tasks_per_page; // muda conforme as pages mudam
$total_tasks = !getAllTasks($connection, $_SESSION['id']) ? 0 : count(getAllTasks($connection, $_SESSION['id']));
$total_pages = ceil($total_tasks / $tasks_per_page);
// $page = max(1, min($page, $total_pages));

if (isset($_GET['page'])) {
    if ($_GET['page'] > $total_pages || $_GET['page'] <= 0) header("location:dashboard.php?page=1"); // se page for maior ou menor que o total de pages, redireciona pro dashboard.php
}

$tasks = getTasksPerPage($connection, $_SESSION['id'], $start_from, $tasks_per_page);

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<?php require 'components/head.php'; ?>

<body class=" vsc-initialized">
    <?php include 'components/header.php'; ?>

    <main class="container">
        <h1 class="display-3 text-start">Bem-vindo ao sistema <?php echo $_SESSION['name'] ?>!</h1>
        <div class="tasks my-5">
            <div class="mb-4 d-flex gap-3 align-items-center">
                <h3>Suas tarefas</h3>
                <button class="btn btn-primary d-inline-flex align-items-center" type="button" data-bs-toggle="modal" data-bs-target="#addTask">
                    Add task
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2" />
                    </svg>
                </button>
                <button class="btn btn-warning  align-items-center" type="button" data-bs-toggle="modal" data-bs-target="#confirmChanges" id="buttonConfirmChanges" style="display:none;">
                    Confirm changes
                </button>
                <?php require "components/modal_addTask.php"; ?>
                <?php require "components/modal_editTaskTitle.php"; ?>
                <?php require "components/modal_confirmChanges.php"; ?>
                <?php require "components/modal_deleteTask.php"; ?>
                <?php require "components/search_bar.php" ?>
            </div>
            <?php !$tasks ? showNoTasksWarning() : listAllTasks($tasks); ?>

        </div>
        <?php !$tasks ? : include "components/nav_pagination.php" //se não tem tarefa não exibe a paginação?>
    </main>
</body>

</html>