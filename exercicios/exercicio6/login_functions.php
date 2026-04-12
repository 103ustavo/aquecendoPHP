<?php

function sanitize($data)
{
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function checkPassword($password, $hash)
{
    return password_verify($password, $hash);
}

function checkEmptyInputs(string $form)
{
    switch ($form) {
        case $form == "formLogin":
            if ($_POST['login_button'] == "submitted" && $_POST['email'] && $_POST['password']) {
                return false;
            } else {
                return true;
            };
            break;
        case $form == "formSignin":
            if ($_POST['signin_button'] == "submitted" && $_POST['email'] && $_POST['name'] && $_POST['password']) {
                return false;
            } else {
                return true;
            }
    }
}
