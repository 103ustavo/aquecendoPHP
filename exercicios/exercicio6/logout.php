<?php
require 'users_functions.php';
session_start(['name' => 'User-Session']);

if (checkSession()) {
    $_SESSION = array();
    session_destroy();
    header("location:index.php");
} else {
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <title>Logout</title>
    <?php require 'components/head.php'; ?>
</head>

<body>
    <h1>fazendo logout...</h1>
</body>

</html>