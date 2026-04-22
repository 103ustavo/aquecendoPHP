<?php
function getUser(mysqli $connection, string $email)
{
    $users = [];
    $query = sprintf("SELECT * FROM users WHERE email='%s'", mysqli_real_escape_string($connection, $email));

    if (showResultsDB($connection, $query) == 0) {
        return false;
    } else {
        foreach (showResultsDB($connection, $query) as $user) {
            foreach ($user as $key => $value) {
                $users[$key] = $value;
            }
        }
        return $users;
    }
}

function createUser(mysqli $connection, string $new_name, string $new_email, string $new_hash)
{
    $new_name = mysqli_real_escape_string($connection, $new_name);
    $new_email = mysqli_real_escape_string($connection, $new_email);
    $new_hash = mysqli_real_escape_string($connection, $new_hash);

    $query = sprintf("INSERT INTO users (email,name,password) VALUES ('%s','%s','%s')", $new_email, $new_name, $new_hash);
    $result = mysqli_query($connection, $query);
    if (!$result) {
        return false;
    } else {
        return $result;
    }
}

function checkSession()
{
    return empty($_SESSION['id']) && empty($_SESSION['name']) && empty($_SESSION['email']) ? false : true;
}
