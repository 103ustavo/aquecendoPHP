<?php

/**
 * Remove caracteres especiais HTML, espaços, barras normais e inversas
 */

function sanitize(string $data): string
{
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

function checkPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

function isInputsEmpty(string $form): ?bool
{
    switch ($form) {
        case $form == "login":
            if (sanitize($_POST['email']) && sanitize($_POST['password'])) {
                return false;
            } else {
                return true;
            };
        case $form == "signin":
            if (sanitize($_POST['email']) && sanitize($_POST['name']) && sanitize($_POST['password'])) {
                return false;
            } else {
                return true;
            }
        default:
            return null;
    }
}
