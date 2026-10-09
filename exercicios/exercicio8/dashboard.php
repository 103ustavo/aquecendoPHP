<?php
require "api/api.php";

$api = new API();

session_start(['name' => 'User-Session']);
!$api->checkSession() ? header("location:index.php") : ""; // se não possui sessão, redireciona pro login 

$tab_title = "Dashboard";

$tasks_per_page = 5;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1; // transforma o param "page" de string para int, se não tiver é 
$start_from = (abs($page) - 1) * $tasks_per_page; // muda conforme as pages mudam
$total_tasks = !$api->getAllTasks($_SESSION['id']) ? 0 : count($api->getAllTasks($_SESSION['id']));
$total_pages = ceil($total_tasks / $tasks_per_page);
// $page = max(1, min($page, $total_pages));

if (isset($_GET['page'])) {
    if ($_GET['page'] > $total_pages || $_GET['page'] <= 0) header("location:dashboard.php?page=1"); // se page for maior ou menor que o total de pages, redireciona pro dashboard.php
}

$tasks = $api->getTasksPerPage($_SESSION['id'], $start_from, $tasks_per_page);

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<?php require 'components/head.php'; ?>

<body class=" vsc-initialized">
    <header class="p-3 text-bg-dark">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between border-bottom py-3">
                <p class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none fs-3">Exercicio 08</p>
                <div class="text-end">
                    <?php require("components/navbar_loggedOn.php"); ?>
                </div>
            </div>
        </div>
    </header>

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
            <?php !$tasks ? API::showNoTasksWarning() : API::listAllTasks($tasks); ?>

        </div>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if ($page > 1) { ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a></li>
                <?php } else { ?>
                    <li class="page-item disabled"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a></li>
                <?php } ?>

                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <?php
                    if ($page == $i) {
                        echo "<li class=\"page-item active\"><a class=\"page-link\" href=\"?page={$i}\">$i</a></li>";
                    } else {
                        echo "<li class=\"page-item\"><a class=\"page-link\" href=\"?page={$i}\">$i</a></li>";
                    }
                    ?>
                <?php } ?>

                <?php if ($page < $total_pages) { ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a></li>
                <?php } else { ?>
                    <li class="page-item disabled"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a></li>
                <?php } ?>
            </ul>
        </nav>
    </main>
</body>

</html>