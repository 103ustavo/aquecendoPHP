<?php
require 'form_functions.php';
require "database.php";
require "config.php";
require "users_functions.php";

session_start(['name' => 'User-Session']);
checkSession() ? header("location:dashboard.php") : ""; // se possui sessão, redireciona pro dashboard
// session_start(['name' => 'User-Session']);
// if (checkSession()) {
//     header("Location:dashboard.php");
// }

$message = "";
$connection = createConnectionDB($server_name, $username, $password, $database_name);

if (isset($_POST['signin_button'])) {
    if (checkEmptyInputs('formSignin')) {
        $message = '<p class="error">Please enter your name and password</p>';
    } else {
        $email = sanitize($_POST['email']);
        $name = sanitize($_POST['name']);
        $password = password_hash(sanitize($_POST['password']), PASSWORD_BCRYPT);
        $result = createUser($connection, $name, $email, $password);
        // print_r(createUser($connection, $name, $email, $password));
        if (!$result) {
            $message = '<p class="error">It\'s was not possible create a new user now</p>';
        } else {
            $_SESSION['id'] = mysqli_insert_id($connection);
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            header("location:dashboard.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Sign-in</title>
    <?php require 'components/head.php'; ?>
</head>

<body class=" vsc-initialized">
    <?php include 'components/header.php'; ?>
    <main class="form-signin w-100 m-auto py-4 bg-body-tertiary rounded mt-5">
        <?php
        $action = "signin.php";
        $form = "signin";
        include 'components/form.php';
        ?>
    </main>

</body>

</html>