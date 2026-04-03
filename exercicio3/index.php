<?php
$tasks = [
    ['id' => 1, 'title' => 'Estudar PHP', 'done' => false],
    ['id' => 2, 'title' => 'Treinar', 'done' => true],
    ['id' => 3, 'title' => 'Ler 10 páginas', 'done' => false],

];
// $options = [1 => 'Listar tarefas', 2 => 'Adicionar tarefa',3 => 'Concluir tarefa', 4 => 'Remover tarefa', 5 => 'Sair'];

function listarTarefas(array $tasks)
{
    $listed_tasks = "";
    foreach ($tasks as $task) {
        $listed_tasks .= "[" . $task['id'] . "] " . $task['title'] . " - " . ($task['done'] ? "Concluída" : "Pendente") . "\n";
    }
    return $listed_tasks;
}

function adicionarTarefas(array $tasks)
{
    $task_title = readline("Título da tarefa: ");
    $task_id = getNextID($tasks);
    $tasks[] = ['id' => $task_id, 'title' => $task_title, 'done' => false];
    echo "\n [$task_id] Tarefa adicionada. ";
}
// echo "\nDISCREPENCIA!!! ".$task['id']." === ".$id;
function verifyID(array $tasks, $new_id)
{
    foreach ($tasks as $task) {
    }
}

function getNextID(array $tasks)
{
    return max(array_column($tasks, 'id')) + 1;
}


function showMenu($tasks)
{
    while (true) {
        echo "1. Listar tarefas\n2. Adicionar tarefa\n3. Concluir tarefa\n4. Remover tarefa\n5. Sair\n";
        $option = readline(": ");
        switch ($option) {
            case 1:
                echo "\n".listarTarefas($tasks)."\n";
                break;
            case 2:
                echo "\n".adicionarTarefas($tasks)."\n";
                break;
            case 3:
                echo "digitou 3 ";
                break;
            case 4:
                echo "digitou 4 ";
                break;
            case 5:
                return false;
        }
    }
}

showMenu($tasks);

// showMenu();
// $option = readline(": ");

// readline_add_history($option);
// print_r(readline_list_history());

// echo getNextID($tasks);
// echo listarTarefas($tasks);
