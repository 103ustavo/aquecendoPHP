<?php
require "api/api.php";

session_start(['name' => 'User-Session']);
API::checkSession() ? header("location:dashboard.php") : "";

$tab_title = "Sign-in";
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<?php require 'components/head.php'; ?>

<body class=" vsc-initialized">
    <?php include 'components/header.php'; ?>
    <main class="form-signin w-100 m-auto py-4 bg-body-tertiary rounded mt-5" id="form-signin">
        <?php require 'components/form_signin.php' ?>
    </main>

</body>

</html>