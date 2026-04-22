<?php
require 'form_functions.php';
require "database.php";
require "config.php";
require "users_functions.php";

session_start(['name' => 'User-Session']);
checkSession() ? header("location:dashboard.php") : "";
// if (checkSession()){
//     header("location:dashboard.php");
// } else if (!checkSession()){
//     header("location:index.php");
// }

$connection = createConnectionDB($server_name, $username, $password, $database_name);

if ($_POST['login_button'] == "submitted") {
    if (isInputsEmpty('login')) {
        echo json_encode(["status" => 404, "message" => "You must type an email and password"]);
    } else {
        $email = sanitize($_POST['email']);
        $password = sanitize($_POST['password']);
        $user = getUser($connection, $email);

        if (!$user) {
            echo json_encode(["status" => 404, "message" => "Usuario nao encontrado"]);
        } else {
            $user_hash = $user['password'];

            if (checkPassword($password, $user_hash)) { // se a senha bater com a hash
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                // header("Location: dashboard.php");
                echo json_encode(["status" => "200", "redirect_url" => "dashboard.php"]);
            } else { // se a senha não bater
                unset($_SESSION['id']);
                unset($_SESSION['name']);
                unset($_SESSION['email']);
                echo json_encode(["status" => "404", "message" => "Invalid credentials"]);
            }
        }
    }
} else {
    echo json_encode(["status" => 404, "message" => "Doenst exist"]);
}
