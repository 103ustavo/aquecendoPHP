<?php
function checkPassword($password, $hash)
{
    return password_verify($password, $hash);
}

function getUser(mysqli $connection, string $name)
{
    $users = [];
    $query = "SELECT * FROM users WHERE name='$name'";

    if (show_db_results($connection, $query) == 0) {
        return false;
    } else {
        foreach (show_db_results($connection, $query) as $user) {
            foreach ($user as $key => $value) {
                $users[$key] = $value;
            }
        }
        return $users;
    }
}
