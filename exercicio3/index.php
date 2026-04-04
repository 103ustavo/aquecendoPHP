<?php
$tasks = [
    ['id' => 1, 'title' => 'Estudar PHP', 'done' => false],
    ['id' => 2, 'title' => 'Treinar', 'done' => true],
    ['id' => 3, 'title' => 'Ler 10 páginas', 'done' => false],

];

function listTasks(array $tasks)
{
    $listed_tasks = "";
    foreach ($tasks as $task) {
        $listed_tasks .= "[" . $task['id'] . "] " . $task['title'] . " - " . ($task['done'] ? "Concluída" : "Pendente") . "\n";
    }
    return $listed_tasks;
}

function addTasks(array &$tasks)
{
    $task_title = readline("Título da tarefa: ");
    $task_id = getNextID($tasks);
    $tasks[] = ['id' => $task_id, 'title' => $task_title, 'done' => false];
    echo "\n[$task_id] [$task_title] Tarefa adicionada. ";
}

function getNextID(array $tasks)
{
    return max(array_column($tasks, 'id')) + 1;
}

function deleteTask(array &$tasks){
    $id = readline("Digite o ID da tarefa: ");
    $task = findTaskIndexById($tasks, $id);

    switch ($task) {
        case $task['code'] == "empty":
            echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
            break;
        case $task['code'] == "not_found":
            echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
            break;
        case $task['code'] == "found":
            $message = "\n\e[1;32mTarefa [" . $tasks[$task['index']]['title'] . "] removida.\e[0m\n";
            unset($tasks[$task['index']]);
            echo $message;
    }
}


function finishTask(array &$tasks)
{
    $id = readline("Digite o ID da tarefa: ");
    $task = findTaskIndexById($tasks, $id);
    // if ($task == "empty") {
    //     echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
    // } elseif ($task == "not_found") {
    //     echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
    // } else {
    //     $tasks[$task]['done'] = true;
    //     echo "\n\e[1;32mTarefa [" . $tasks[$task]['title'] . "] concluída.\e[0m\n";
    // }
    switch ($task) {
        case $task['code'] == "empty":
            echo "\n\e[1;31mTarefa não localizada, ID inválido\e[0m\n";
            break;
        case $task['code'] == "not_found":
            echo "\n\e[1;31mTarefa não localizada, ID não existe\e[0m\n";
            break;
        case $task['code'] == "found":
            $tasks[$task['index']]['done'] = true;
            echo "\n\e[1;32mTarefa [" . $tasks[$task['index']]['title'] . "] concluída.\e[0m\n";
    }
}

function findTaskIndexById($tasks, $id)
{
    switch ($id) {
        case strlen($id) == 0:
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
    //     return ['index' => null, 'code' => "empty"];
    // } elseif (array_search($id, array_column($tasks, 'id')) === false) {
    //     return ['index' => null, 'code' => "not_found"];
    // } else {
    //     foreach ($tasks as $index => $task) {
    //         if ($task['id'] == $id) {
    //             return ['index' => $index, 'code' => "found"];
    //         }
    //     }
    // }
}

function showMenu($tasks)
{
    echo "1. Listar tarefas\n2. Adicionar tarefa\n3. Concluir tarefa\n4. Remover tarefa\n5. Sair\n";
}

while (true) {
    showMenu($tasks);
    $option = readline(": ");
    switch ($option) {
        case 1:
            echo "\n" . listTasks($tasks) . "\n";
            break;
        case 2:
            echo "\n" . addTasks($tasks) . "\n";
            break;
        case 3:
            echo "\n" . finishTask($tasks);
            break;
        case 4:
            echo "\n" . deleteTask($tasks);
            break;
        case 5:
            return false;
    }
}
