<?php
require 'form_functions.php';
require "database.php";
require "config.php";
require "users_functions.php";

session_start(['name' => 'User-Session']);
checkSession() ? header("location:dashboard.php") : "";

// usando o operador ternário, nao sei o que colocar na condição de else sem crashar a página
// acho que na verdade, por outro exercicio tem arquivos e códigos iguais, interfere na sessão desse exercicio...

// session_start(['name' => 'User-Session']);
// if (checkSession()) {
//     header("Location:dashboard.php");
// }

$message = "";
$connection = createConnectionDB($server_name, $username, $password, $database_name);

if (isset($_POST['login_button'])) {
    if (checkEmptyInputs('formLogin')) {
        $message = '<p class="error">Please enter your email and password</p>';
    } else {
        $email = sanitize($_POST['email']);
        $password = sanitize($_POST['password']);
        $user = getUser($connection, $email);

        if (!$user) {
            $message = "<p id='error' class='error'>Invalid credentials</p>";
        } else {
            $user_hash = $user['password'];

            if (checkPassword($password, $user_hash)) { // se a senha bater com a hash
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                header("Location: dashboard.php");
            } else { // se a senha não bater
                unset($_SESSION['id']);
                unset($_SESSION['name']);
                unset($_SESSION['email']);
                $message = "<p id='error' class='error'>Invalid credentials</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Log-in</title>
    <?php require 'components/head.php'; ?>
</head>

<body class=" vsc-initialized">
    <?php include 'components/header.php';?>
    <main class="form-signin w-100 m-auto py-4 bg-body-tertiary rounded mt-5">
        <?php
        $action = "login.php";
        $form = "login";
        include 'components/form.php'; ?>

    </main>
</body>

</html>