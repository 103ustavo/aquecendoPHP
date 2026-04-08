<?php
$server_name = "localhost";
$username = "root";
$password = "";
$database_name = "exercicio4";

function create_database_connection(string $server_name, string $username, string $password, string $database_name)
{
    return mysqli_connect($server_name, $username, $password, $database_name);
}

function show_database_results(mysqli $connection, string $query)
{
    $result = mysqli_query($connection, $query);
    // $result_array = [];
    if (mysqli_num_rows($result) > 0) {
        // while ($rows = mysqli_fetch_all($result)) {
        //     array_push($result_array,$rows);
        // }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        echo "0 results";
    }
}

function getTasks(mysqli $connection)
{
    $query = "SELECT * FROM tasks";
    foreach (show_database_results($connection, $query) as $i) {
        $tasks[] = $i;
    }
    return $tasks;
}

function close_database_connection(\mysqli $connection)
{
    if (mysqli_close($connection)) {
        return true;
    } else {
        die("\n\e[1;31mConnection failed to close:\e[0m\n");
    }
}

function listTasks(array $tasks)
{
    $listed_tasks = "";
    foreach ($tasks as $task) {
        $listed_tasks .= "[" . $task['id'] . "] " . $task['title'] . " - " . ($task['done'] ? "Concluída" : "Pendente") . "\n";
    }
    return $listed_tasks;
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
    // $task_id = getNextID($tasks);
    // $tasks[] = ['id' => $task_id, 'title' => $task_title, 'done' => false];
    // echo "\n[$task_id] [$task_title] Tarefa adicionada. ";
}

// function getNextID(array $tasks)
// {
//     return max(array_column($tasks, 'id')) + 1;
// }

function deleteTask(array &$tasks, mysqli $connection)
{
    $id = readline("Digite o ID da tarefa: ");
    $task = findTaskIndexById($tasks, $id);
    $query = "DELETE FROM tasks WHERE id={$id}";

    switch ($task) {
        case $task['code'] == "empty":
            echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
            break;
        case $task['code'] == "not_found":
            echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
            break;
        case $task['code'] == "found":
            $message = "\n\e[1;32mTarefa [" . $tasks[$task['index']]['title'] . "] removida.\e[0m\n";
            $message_error = "\n\e[1;31mNão foi possível remover tarefa.\e[0m\n";
            if (mysqli_query($connection, $query)) {
                echo $message;
            } else {
                echo $message_error;
            }
    }
}

function finishTask(array &$tasks, mysqli $connection)
{
    $id = readline("Digite o ID da tarefa: ");
    $task = findTaskIndexById($tasks, $id);
    $query = "UPDATE tasks SET done = 1 WHERE id={$id}";
    // if ($task == "empty") {
    //  echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
    // } elseif ($task == "not_found") {
    //  echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
    // } else {
    //  $tasks[$task]['done'] = true;
    //  echo "\n\e[1;32mTarefa [" . $tasks[$task]['title'] . "] concluída.\e[0m\n";
    // }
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
    // if (strlen($id) == 0) {
    //  return ['index' => null, 'code' => "empty"];
    // } elseif (array_search($id, array_column($tasks, 'id')) === false) {
    //  return ['index' => null, 'code' => "not_found"];
    // } else {
    //  foreach ($tasks as $index => $task) {
    //   if ($task['id'] == $id) {
    //    return ['index' => $index, 'code' => "found"];
    //   }
    //  }
    // }
}

function showMenu()
{
    echo "1. Listar tarefas\n2. Adicionar tarefa\n3. Concluir tarefa\n4. Remover tarefa\n5. Sair\n";
}

function runMain(mysqli $connection)
{
    while (true) {
        showMenu();
        $tasks = getTasks($connection);
        $option = readline(": ");
        switch ($option) {
            case 1:
                echo "\n" . listTasks($tasks) . "\n";
                break;
            case 2:
                echo "\n" . addTasks($connection) . "\n";
                break;
            case 3:
                echo "\n" . finishTask($tasks, $connection);
                break;
            case 4:
                echo "\n" . deleteTask($tasks, $connection);
                break;
            case 5:
                return false;
        }
    }
    close_database_connection($connection);
}


$connection = create_database_connection($server_name, $username, $password, $database_name);
runMain($connection);
