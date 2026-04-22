<?php require "api/users_functions.php";
session_start(['name' => 'User-Session']);
checkSession() ? header("location:dashboard.php") : "";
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
        $form = "signin";
        include 'components/form.php';
        ?>
    </main>

</body>

</html>