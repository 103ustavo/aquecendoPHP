<?php
require "database.php";
require "config.php";
require "users_functions.php";
require "login_functions.php";

session_start(['name' => 'User-Session']);
if (checkSession()) {
    header("Location:dashboard.php");
}

$message = "";
$connection = create_db_connection($server_name, $username, $password, $database_name);

if (isset($_POST['login_button'])) {
    if (checkEmptyInputs('formLogin')) {
        $message = '<p class="error">Please enter your email and password</p>';
    } else {
        $email = sanitize($_POST['email']);
        $password = sanitize($_POST['password']);
        // $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        // $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
        $user = getUser($connection, $email);

        if (!$user) {
            $message = "<p id='error' class='error'>Invalid credentials</p>";
        } else {
            $user_hash = $user['password'];

            if (checkPassword($password, $user_hash)) {
                // if (createSession(['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']])) {
                //     header("Location: http://$host$uri/dashboard.php");
                // } else {
                //     $message = "<p id='info' class='error'>An error occured during the session creation</p>";
                // }
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                header("Location: dashboard.php");
                print_r($_SESSION);
                // var_dump((!isset($_SESSION['id'])) && (!isset($_SESSION['name'])) && (!isset($_SESSION['email'])));

            } else {
                unset($_SESSION['id']);
                unset($_SESSION['name']);
                unset($_SESSION['email']);
                $message = "<p id='error' class='error'>Invalid credentials</p>"; // pra avançar pro próximo passo, tem que continuar daqui
            }
        }
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Log-in</title>
    <?php require 'components/head.php'  ?>
</head>

<body>
    <?php include "components/header.php"; ?>
    <main>
        <div class="form-login w-100 m-auto">
            <form action="index.php" method="POST" id="formLogin" novalidate>
                <div class="text-white">
                    <h1 class="h3 mb-3 fw-normal">Log-in</h1>
                    <div class="mb-3">
                        <label class="form-label" for="inputEmail">Email</label>
                        <input class="form-control" type="email" name="email" id="loginEmail" placeholder="Your email" onchange="checkInputs(loginInputs)" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="inputPassword">Password</label>
                        <input class="form-control" type="password" name="password" id="loginPassword" placeholder="Type your password" />
                    </div>
                </div>
                <?php echo $message; ?>
                <span id="error" style="display:none;"></span>
                <span id="info" style="display:none;"></span>
                <button class="btn btn-primary w-100" type="submit" name="login_button" value="submitted" onclick="return submitForm('login')">Login</button>
            </form>
        </div>
    </main>
    <?php include "components/footer.php"; ?>
</body>

</html>