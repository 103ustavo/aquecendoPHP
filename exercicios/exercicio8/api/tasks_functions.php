<?php
function getAllTasks(mysqli $connection, string $user_id): null|array
{
    $query = "SELECT * FROM tasks WHERE user_id='$user_id'";
    $result = showResultsDB($connection, $query);
    if (!$result) {
        return null;
    } else {
        return is_null($result) ? null : $result;
    }
}

function getTasksPerPage(mysqli $connection, string $user_id, int $start_from, int $tasks_per_page): null|array
{
    $query = "SELECT * FROM tasks WHERE user_id='$user_id' LIMIT $start_from,$tasks_per_page";
    $result = showResultsDB($connection, $query);
    if (!$result) {
        return null;
    } else {
        return is_null($result) ? null : $result;
    }
}

function editTaskTitle(mysqli $connection, string $new_task_title, string $task_id): null|true
{
    $query = "UPDATE tasks SET title='$new_task_title' WHERE id=$task_id";
    $result = mysqli_query($connection, $query);
    if (!$result) {
        return null;
    } else {
        return $result;
    }
}


function searchTask(mysqli $connection, string $user_id, string $task_title_query, string $filter): null|array|false
{
    // $queryALL_TASKS = "SELECT * FROM tasks WHERE AND title LIKE '%$task_title_query% AND user_id='$user_id'";
    // $queryFILTER = "SELECT * FROM tasks WHERE AND title LIKE '%$task_title_query% AND done='$task_done' AND user_id='$user_id'";
    switch ($filter) {
        case "todas":
            $query = "SELECT id,title,done FROM tasks WHERE user_id='$user_id' AND title LIKE '%$task_title_query%'";
            return querySearchedTask($connection, $query);
            break;
        case "pendentes":
            $query = "SELECT id,title,done FROM tasks WHERE user_id='$user_id' AND title LIKE '%$task_title_query%' AND done=0";
            return querySearchedTask($connection, $query);
            break;
        case "concluidas":
            $query = "SELECT id,title,done FROM tasks WHERE user_id='$user_id' AND title LIKE '%$task_title_query%' AND done=1";
            return querySearchedTask($connection, $query);
            break;
        default:
            return null;
            break;
    }
}

function querySearchedTask(mysqli $connection, string $query)
{
    $result = showResultsDB($connection, $query);
    if (!$result) {
        return false;
    } else {
        return $result;
    }
}

function showNoTasksWarning()
{
    echo '<p class="text-center display-6 mt-5" ><strong>You don\'t have tasks</strong></p>';
}

function listAllTasks(array $tasks): void
{
    echo '<div class="d-grid gap-0 row-gap-3 column-gap-3" style="grid-template-columns: repeat(2,1fr);" id="tasks-area">';
    foreach ($tasks as $task) {
        $task['done'] = $task['done'] ? "Concluída" : "Pendente";
        if ($task['done'] == "Concluída") {
            $input = "<input type=\"checkbox\" class=\"form-check-input task\" id=\"task{$task["id"]}\" checked>";
        } else {
            $input = "<input type=\"checkbox\" class=\"form-check-input task\" id=\"task{$task["id"]}\">";
        }
        require("components/modal_deleteTask.php");
        require("components/card.php");
    }
    echo '</div>';
}

function addTasks(mysqli $connection, string $task_title, string $user_ID): string|false
{
    $task_title = mysqli_real_escape_string($connection, $task_title); // caracteres como ','',\n,\r... vão ser escapados
    $query = sprintf("INSERT INTO tasks (title,user_id,done) VALUES ('%s','%s',0)", $task_title, $user_ID);

    if (mysqli_query($connection, $query)) {
        $task_id = mysqli_insert_id($connection);
        return json_encode(['task_ID' => $task_id, 'task_title' => $task_title]);
    } else {
        return false;
    }
}

function deleteTask(array $tasks, string $taskID, mysqli $connection): bool
{
    $taskID = mysqli_real_escape_string($connection, $taskID); // caracteres como ','',\n,\r... vão ser escapados
    $query = sprintf("DELETE FROM tasks WHERE id=%s", $taskID);
    $task = findTaskIndexById($tasks, $taskID);

    if (verifyTask($task)) {
        if (mysqli_query($connection, $query)) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}

function verifyTask(array $task): bool
{
    switch ($task) {
        case $task['code'] == "empty":
            return false;
        case $task['code'] == "not_found":
            return false;
        case $task['code'] == "found":
            return true;
        default:
            return false;
    }
}

function finishTask(string $taskID, string $userID, int $checked, array $tasks, mysqli $connection): bool
{
    $taskID = mysqli_real_escape_string($connection, $taskID);
    $userID = mysqli_real_escape_string($connection, $userID); // caracteres como ','',\n,\r... vão ser escapados
    $checked = !$checked ? 0 : 1;

    $query = sprintf("UPDATE tasks SET done = %s WHERE id=%s AND user_id=%s", $checked, $taskID, $userID);
    $task = findTaskIndexById($tasks, $taskID);
    if (verifyTask($task)) {
        if (mysqli_query($connection, $query)) {
            return true;
        } else {
            return false;
        }
    }
    return false;
}

function findTaskIndexById(array $tasks, string $id)
{
    switch ($id) {
        case is_null($id):
            return ['index' => null, 'code' => "empty"];
        case array_search($id, array_column($tasks, 'id')) === false:
            return ['index' => null, 'code' => "not_found"];
        default:
            foreach ($tasks as $index => $task) {
                if ($task['id'] == $id) {
                    return ['index' => $index, 'code' => "found"];
                }
            }
    }
}
