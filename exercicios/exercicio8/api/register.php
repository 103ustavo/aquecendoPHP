<?php
require 'api.php';
require 'form_functions.php';

$api = new API();

session_start(['name' => 'User-Session']);
$api->checkSession() ? header("location:dashboard.php") : ""; // se possui sessão, redireciona pro dashboard

if ($_POST['signin_button'] == "submitted") json_encode(["status" => 404, "message" => "Please send an valid signin"]);
if (isInputsEmpty('signin')) echo json_encode(["status" => 404, "message" => "Please enter your name and password"]);

$email = sanitize($_POST['email']);
$name = sanitize($_POST['name']);
$password = password_hash(sanitize($_POST['password']), PASSWORD_BCRYPT);
$result = $api->createUser($name, $email, $password);

if (!$result) echo json_encode(["status" => 404, "message" => "It's was not possible create a new user now"]);

$_SESSION['id'] = mysqli_insert_id($api->getConnection());
$_SESSION['name'] = $name;
$_SESSION['email'] = $email;

echo json_encode(["status" => 200, "redirect_url" => "dashboard.php"]);