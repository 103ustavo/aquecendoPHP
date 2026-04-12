<?php
require 'users_functions.php';

session_start(['name' => 'User-Session']);
if (!checkSession()) {
    header("Location:index.php");
}

$user_name = $_SESSION['name'];

?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>

    <head>
        <title>Dashboard</title>
        <?php require 'components/head.php'  ?>
    </head>
</head>

<body>
    <?php include "components/header.php"; ?>
    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-body-tertiary">
        <div id="main" class="col-md-6 p-lg-5 mx-auto my-5">
            <h1 class='display-3 fw-bold'> Welcome to the system! </h1>
            <?php echo "<h2 class='display-5 fw-bold'>$user_name</h2>" ?>
            <h3 class="fw-normal text-muted mb-3">Look below this cool thing!!!</h3>
            <img src="assets/images/galo_top.jpg" class="rounded text-center mx-auto d-block" alt="Galo top de tênis preto da Nike" height="200px" width="200px">
        </div>
        <?php include 'components/my_account.php' ?>
    </div>
    <?php include 'components/footer.php'; ?>
</body>

</html>