<?php
require 'form_functions.php';
require "database.php";
require "config.php";
require "users_functions.php";

session_start(['name' => 'User-Session']);
checkSession() ? header("location:dashboard.php") : ""; // se possui sessão, redireciona pro dashboard

$connection = createConnectionDB($server_name, $username, $password, $database_name);

if ($_POST['signin_button'] == "submitted") {
    if (isInputsEmpty('signin')) {
        echo json_encode(["status" => 404, "message" => "Please enter your name and password"]);
    } else {
        $email = sanitize($_POST['email']);
        $name = sanitize($_POST['name']);
        $password = password_hash(sanitize($_POST['password']), PASSWORD_BCRYPT);
        $result = createUser($connection, $name, $email, $password);

        if (!$result) {
            echo json_encode(["status" => 404, "message" => "It's was not possible create a new user now"]);
        } else {
            $_SESSION['id'] = mysqli_insert_id($connection);
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            echo json_encode(["status" => 200, "redirect_url" => "dashboard.php"]);
        }
    }
} else {
    echo json_encode(["status"=>404,"message"=>"Please send an valid signin"]);
}
?>