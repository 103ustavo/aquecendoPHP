<?php

class API
{
    protected mysqli $connection;
    function __construct()
    {
        require "config.php";
        require "database.php";
        $this->connection = Database::createConnectionDB($server_name, $username, $password, $database_name);
        return $this->connection ? true : die("An error occured on the API trying to connect to the database.");
    }

    function getConnection(): mysqli
    {
        return $this->connection;
    }

    function getAllTasks(string $user_id): array|false|string
    {
        $query = "SELECT * FROM tasks WHERE user_id='$user_id'";
        $result = Database::showResultsDB($this->connection, $query);
        return $result->fetch_all(MYSQLI_ASSOC) ?: false;
    }

    function getTasksPerPage(string $user_id, int $start_from, int $tasks_per_page): array
    {
        $query = "SELECT * FROM tasks WHERE user_id='$user_id' LIMIT $start_from,$tasks_per_page";
        $result = Database::showResultsDB($this->connection, $query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    function getUser(string $email): array|false|null
    {
        $query = sprintf("SELECT * FROM users WHERE email='%s'", mysqli_real_escape_string($this->connection, $email));
        $result = Database::showResultsDB($this->connection, $query);
        return $result->fetch_assoc();
    }

    function createUser(string $new_name, string $new_email, string $new_hash): mysqli_result|bool
    {
        $new_name = mysqli_real_escape_string($this->connection, $new_name);
        $new_email = mysqli_real_escape_string($this->connection, $new_email);
        $new_hash = mysqli_real_escape_string($this->connection, $new_hash);

        $query = sprintf("INSERT INTO users (email,name,password) VALUES ('%s','%s','%s')", $new_email, $new_name, $new_hash);
        $result = Database::showResultsDB($this->connection, $query);
        return $result;
    }

    function addTask(string $task_title, string $user_ID): array|false
    {
        $task_title = mysqli_real_escape_string($this->connection, $task_title); // caracteres como ','',\n,\r... vão ser escapados
        $query = sprintf("INSERT INTO tasks (title,user_id,done) VALUES ('%s','%s',0)", $task_title, $user_ID);
        $result = Database::showResultsDB($this->connection, $query);
        $task_id = mysqli_insert_id($this->connection);
        return $result ? ["task_id" => $task_id, "task_title" => $task_title] : false;
    }

    function deleteTask(string $taskID): mysqli_result|bool
    {
        $taskID = mysqli_real_escape_string($this->connection, $taskID); // caracteres como ','',\n,\r... vão ser escapados
        $query = sprintf("DELETE FROM tasks WHERE id=%s", $taskID);
        $task = $this->findTaskById($taskID);
        if ($task) return Database::showResultsDB($this->connection, $query);
        else return false;
    }

    function editTaskTitle(string $new_task_title, string $task_id): bool
    {
        $query = "UPDATE tasks SET title='$new_task_title' WHERE id=$task_id";
        $result = Database::showResultsDB($this->connection, $query);
        return $result;
    }

    function searchTask(string $user_id, string $task_title_query, string $filter): array|false
    {
        switch ($filter) {
            case "todas":
                $query = "SELECT id,title,done FROM tasks WHERE user_id='$user_id' AND title LIKE '%$task_title_query%'";
                return Database::showResultsDB($this->connection, $query)->fetch_all(MYSQLI_ASSOC) ?: false;
            case "pendentes":
                $query = "SELECT id,title,done FROM tasks WHERE user_id='$user_id' AND title LIKE '%$task_title_query%' AND done=0";
                return Database::showResultsDB($this->connection, $query)->fetch_all(MYSQLI_ASSOC) ?: false;
            case "concluidas":
                $query = "SELECT id,title,done FROM tasks WHERE user_id='$user_id' AND title LIKE '%$task_title_query%' AND done=1";
                return Database::showResultsDB($this->connection, $query)->fetch_all(MYSQLI_ASSOC) ?: false;
            default:
                return false;
        }
    }

    function findTaskById(string $taskID): bool
    {
        $query = sprintf("SELECT * FROM tasks WHERE id=%s", $taskID);
        $result = Database::showResultsDB($this->connection, $query);
        return $result->fetch_assoc() ? true : false;
    }

    function finishTask(string $taskID, string $userID, int $checked): bool
    {
        $taskID = mysqli_real_escape_string($this->connection, $taskID);
        $userID = mysqli_real_escape_string($this->connection, $userID); // caracteres como ','',\n,\r... vão ser escapados
        $checked = !$checked ? 0 : 1;

        $query = sprintf("UPDATE tasks SET done = %s WHERE id=%s AND user_id=%s", $checked, $taskID, $userID);
        $task = $this->findTaskById($taskID);
        if ($task) return Database::showResultsDB($this->connection, $query);
        else return false;
    }

    static function checkSession(): bool
    {
        return empty($_SESSION['id']) && empty($_SESSION['name']) && empty($_SESSION['email']) ? false : true;
    }

    static function showNoTasksWarning(): void
    {
        echo '<p class="text-center display-6 mt-5" ><strong>You don\'t have tasks</strong></p>';
    }

    static function listAllTasks(array $tasks): void
    {
        echo '<div class="d-grid gap-0 row-gap-3 column-gap-3" style="grid-template-columns: repeat(2,1fr);" id="tasks-area">';
        foreach ($tasks as $task) {
            $task['done'] = $task['done'] ? "Concluída" : "Pendente";
            if ($task['done'] == "Concluída") {
                $input = "<input type=\"checkbox\" class=\"form-check-input task\" id=\"task{$task["id"]}\" checked>";
            } else {
                $input = "<input type=\"checkbox\" class=\"form-check-input task\" id=\"task{$task["id"]}\">";
            }
            require("components/card.php");
        }
        echo '</div>';
    }
}