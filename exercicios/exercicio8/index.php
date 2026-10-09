<?php
require "api/api.php";

session_start(['name' => 'User-Session']);
API::checkSession() ? header("location:dashboard.php") : "";

$tab_title = "Log-in";
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<?php require 'components/head.php'; ?>

<body class="vsc-initialized">
    <header class="p-3 text-bg-dark">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between border-bottom py-3">
                <p class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none fs-3">Exercicio 08</p>
                <div class="text-end">
                    <?php require("components/navbar_loggedOff.php"); ?>
                </div>
            </div>
        </div>
    </header>
    <main class="form-signin w-100 m-auto py-4 bg-body-tertiary rounded mt-5" id="form-login">
        <?php require 'components/form_login.php' ?>
    </main>
</body>

</html>