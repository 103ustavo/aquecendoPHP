<?php
require "api.php";

session_start(['name' => 'User-Session']);

if ($_SERVER['REQUEST_METHOD'] === "POST") header("location:index.php");
if (API::checkSession()) {
    $_SESSION = array();
    session_unset();
    session_destroy();
    header("location:../index.php");
}