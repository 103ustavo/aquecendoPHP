<?php
function getTasks(mysqli $connection, $user_id): array
{
    $query = "SELECT * FROM tasks WHERE user_id='$user_id'";
    foreach (showResultsDB($connection, $query) as $i) {
        $tasks[] = $i;
    }
    return $tasks;
}

function listTasks(array $tasks)
{
    foreach ($tasks as $task) {
        $task['done'] = $task['done'] ? "Concluída" : "Pendente";
        if ($task['done'] == "Concluída") {
            $input = "<input type=\"checkbox\" class=\"form-check-input\" id=\"task{$task["id"]}\" checked>";
        } else {
            $input = "<input type=\"checkbox\" class=\"form-check-input\" id=\"task{$task["id"]}\">";
        }

        require "components/modal.php";
        require "components/card.php";
        echo "
        {$card}
        {$modal}
        ";
    }
}

function addTasks(mysqli $connection)
{
    $task_title = readline("Título da tarefa: ");
    $query = "INSERT INTO tasks (title,done) VALUES ('{$task_title}',0)";
    if (mysqli_query($connection, $query)) {
        $task_id = mysqli_insert_id($connection);
        echo "\n\e[1;32m[{$task_id}] [$task_title] Tarefa adicionada\e[0m. ";
    } else {
        echo "\n\e[1;31mErro ao adicionar tarefa [{$task_title}]: \e[0m\n" . mysqli_error($connection);
    }
}

function deleteTask(array $tasks, $taskID, mysqli $connection) : bool // parei aqui, função tem que achar tarefa pelos params
{
    $query = "DELETE FROM tasks WHERE id={$taskID}";
    $task = findTaskIndexById($tasks, $taskID);
    // $message = "\n\e[1;32mTarefa [" . $tasks[$task['index']]['title'] . "] removida.\e[0m\n";
    // $message_error = "\n\e[1;31mNão foi possível remover tarefa.\e[0m\n";
    if (verifyTask($task)) {
        if (mysqli_query($connection,$query)){
            // return $message;
            return true;
        } else{
            // return $message_error;
            return false;
        }
    } else{
        return false;
    }
}

function verifyTask(array $task)
{
    switch ($task) {
        case $task['code'] == "empty":
            // echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
            return false;
            break;
        case $task['code'] == "not_found":
            // echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
            return false;
            break;
        case $task['code'] == "found":
            return true;
            break;
        default:
            return false;
    }
}

function finishTask(array $tasks, mysqli $connection)
{
    $id = readline("Digite o ID da tarefa: ");
    $task = findTaskIndexById($tasks, $id);
    $query = "UPDATE tasks SET done = 1 WHERE id={$id}";

    switch ($task) {
        case $task['code'] == "empty":
            echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
            break;
        case $task['code'] == "not_found":
            echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
            break;
        case $task['code'] == "found":
            $message = "\n\e[1;32mTarefa [" . $tasks[$task['index']]['title'] . "] concluída.\e[0m\n";
            $message_error = "\n\e[1;31mNão foi possível concluir tarefa.\e[0m\n";
            if (mysqli_query($connection, $query)) {
                echo $message;
            } else {
                echo $message_error;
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