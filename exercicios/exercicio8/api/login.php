<?php
require "api.php";
require "form_functions.php";

$api = new API();

session_start(['name' => 'User-Session']);
$api->checkSession() ? header("location:dashboard.php") : ""; // se possui sessão, redireciona pro dashboard

if ($_POST['login_button'] == "submitted") {
    if (isInputsEmpty('login')) {
        echo json_encode(["status" => 404, "message" => "You must type an email and password"]);
    } else {
        $email = sanitize($_POST['email']);
        $password = sanitize($_POST['password']);
        $user = $api->getUser($email);

        if (!$user) {
            echo json_encode(["status" => 404, "message" => "Invalid credentials"]);
        } else {
            $user_hash = $user['password'];

            if (checkPassword($password, $user_hash)) { // se a senha bater com a hash
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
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
    echo json_encode(["status" => 404, "message" => "Please send an valid login"]);
}
