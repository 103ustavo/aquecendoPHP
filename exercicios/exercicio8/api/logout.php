<?php
require 'users_functions.php';
session_start(['name' => 'User-Session']);

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (checkSession()) {
        $_SESSION = array();
        session_unset();
        session_destroy();
        // header("location:index.php");
    } else {
        // header("location:index.php");
    }
} else {
    header("location:index.php");
}
