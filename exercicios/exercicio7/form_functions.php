<?php

function sanitize($data)
{
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function checkPassword($password, $hash)
{
    return password_verify($password, $hash);
}

function checkEmptyInputs(string $form)
{
    switch ($form) {
        case $form == "formLogin":
            if ($_POST['login_button'] == "submitted" && $_POST['email'] && $_POST['password']) {
                return false;
            } else {
                return true;
            };
            break;
        case $form == "formSignin":
            if ($_POST['signin_button'] == "submitted" && $_POST['email'] && $_POST['name'] && $_POST['password']) {
                return false;
            } else {
                return true;
            }
    }
}

// function submitSignIn()
// {
//     $message = "";
//     $connection = createConnectionDB($server_name, $username, $password, $database_name);

//     if (isset($_POST['signin_button'])) {
//         if (checkEmptyInputs('formSignin')) {
//             $message = '<p class="error">Please enter your name and password</p>';
//         } else {
//             $email = sanitize($_POST['email']);
//             $name = sanitize($_POST['name']);
//             $password = password_hash(sanitize($_POST['password']), PASSWORD_BCRYPT);
//             // print_r(createUser($connection, $name, $email, $password));
//             !createUser($connection, $name, $email, $password) ? $message = '<p class="error">It\'s was not possible create a new user now</p>' : header("location:dashboard.php");
//         }
//     }
// }
