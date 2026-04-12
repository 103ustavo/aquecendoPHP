<?php
require 'database.php';
require 'config.php';
require "users_functions.php";
require "login_functions.php";

session_start(['name' => 'User-Session']);
if (checkSession()) {
    header("Location:dashboard.php");
}

$message = "";
$connection = create_db_connection($server_name, $username, $password, $database_name);

if (isset($_POST['signin_button'])) {
    if (checkEmptyInputs('formSignin')) {
        $message = '<p class="error">Please enter your name and password</p>';
    } else {
        $email = sanitize($_POST['email']);
        $name = sanitize($_POST['name']);
        $password = password_hash(sanitize($_POST['password']), PASSWORD_BCRYPT);
        print_r(createUser($connection, $name, $email, $password));
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Sign-In</title>
    <?php require 'components/head.php'  ?>
</head>


<body>
    <?php include 'components/header.php' ?>
    <main>
        <div class="form-login w-100 m-auto">
            <form action="register.php" method="POST" id="formSignin">
                <div class="text-white">
                    <h1 class="h3 mb-3 fw-normal">Sign-in</h1>
                    <div class="mb-3">
                        <label class="form-label" for="inputEmail">Email</label>
                        <input class="form-control" type="email" name="email" id="signinEmail" placeholder="Your email">
                    </div>
                    <div class=" mb-3">
                        <label class="form-label" for="inputName">Name</label>
                        <input class="form-control" type="text" name="name" id="signinName" placeholder="Your name" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="inputPassword">Password</label>
                        <input class="form-control" type="password" name="password" id="signinPassword" placeholder="Type your password" />
                    </div>
                </div>
                <span id="error" style="display:none;"></span>
                <span id="info" style="display:none;"></span>
                <?php echo $message; ?>
                <button class="btn btn-primary w-100" type="submit" name="signin_button" value="submitted" onclick="return submitForm('signin')">Sign in</button>
            </form>
        </div>
    </main>
    <?php include 'components/footer.php' ?>
</body>

</html>