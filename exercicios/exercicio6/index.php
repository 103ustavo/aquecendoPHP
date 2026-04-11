<?php
require "database.php";
require "config.php";
require "users_functions.php";
require "login_functions.php";

$message = "";
$connection = create_db_connection($server_name, $username, $password, $database_name);

if (isset($_POST['login_button'])) {
    if (checkEmptyInputs()) {
        $message = '<p class="error">Please enter your name and password</p>';
    } else {
        $name = sanitize($_POST['name']);
        $password = sanitize($_POST['password']);
        // $name = filter_input(INPUT_POST,"name",FILTER_SANITIZE_SPECIAL_CHARS);
        // $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
        $user = getUser($connection, $name);

        if (!$user) {
            $message = "<p class='error'>Login inválido</p>";
        } else {
            $user_hash = $user['password'];

            if (checkPassword($password, $user_hash)) {
                $message = "<p class='success'>Login com sucesso!!</p>";
            } else {
                $message = "<p class='error'>Login inválido</p>";
            }
        }
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="dark">
<?php require 'components/head.php' ?>

<body>
    <?php include "components/header.php"; ?>
    <main>
        <div class="form-login w-100 m-auto">
            <form action="index.php" method="POST" id="formLogin">
                <div class="text-white">
                    <h1 class="h3 mb-3 fw-normal">Log-in</h1>
                    <div class="mb-3">
                        <label class="form-label" for="inputName">Name</label>
                        <input class="form-control" type="text" name="name" id="loginName" placeholder="Your name" />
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