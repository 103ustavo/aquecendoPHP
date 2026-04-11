<?php

function sanitize($data)
{
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function checkEmptyInputs()
{
    if ($_POST['login_button'] == "submitted" && $_POST['name'] && $_POST['password']) {
        return false;
    } else {
        // return true;
        return '<p class="error">Please enter your name and password</p>';
    }
}
