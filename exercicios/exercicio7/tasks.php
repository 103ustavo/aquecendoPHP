<?php
function getTasks(mysqli $connection, $user_id)
{
    $query = "SELECT * FROM tasks WHERE user_id='$user_id'";
    if (!showResultsDB($connection, $query)) {
        return null;
    } else {
        foreach (showResultsDB($connection, $query) as $i) {
            $tasks[] = $i;
        }
    }
    return is_null($tasks) ? null : $tasks;
}

function listTasks(array $tasks)
{
    $counter_variable = 0;
    foreach ($tasks as $task) {
        $task['done'] = $task['done'] ? "Concluída" : "Pendente";
        if ($task['done'] == "Concluída") {
            $input = "<input type=\"checkbox\" class=\"form-check-input\" id=\"task{$task["id"]}\" checked>";
        } else {
            $input = "<input type=\"checkbox\" class=\"form-check-input\" id=\"task{$task["id"]}\">";
        }
        // variaveis como $input, $counter_variable, vão ser usadas nos componentes abaixo: $card e $modal
        ++$counter_variable; // coloquei pra nomear os IDs das tarefas de forma sequencial

        require "components/modal_deleteTask.php";
        require "components/card.php";
        echo "
        {$card}
        {$modal}\n";
    }
}

function addTasks(mysqli $connection, string $task_title, $user_ID)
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

function deleteTask(array $tasks, $taskID, mysqli $connection): bool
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

function verifyTask(array $task)
{
    switch ($task) {
        case $task['code'] == "empty":
            return false;
            break;
        case $task['code'] == "not_found":
            return false;
            break;
        case $task['code'] == "found":
            return true;
            break;
        default:
            return false;
    }
}

function finishTask($taskID, $userID, $checked, array $tasks, mysqli $connection)
{
    $taskID = mysqli_real_escape_string($connection, $taskID); // caracteres como ','',\n,\r... vão ser escapados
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
}

function findTaskIndexById(array $tasks, string $id)
{
    switch ($id) {
        case is_null($id):
            return ['index' => null, 'code' => "empty"];
            break;
        case array_search($id, array_column($tasks, 'id')) === false:
            return ['index' => null, 'code' => "not_found"];
            break;
        default:
            foreach ($tasks as $index => $task) {
                if ($task['id'] == $id) {
                    return ['index' => $index, 'code' => "found"];
                }
            }
    }
}
