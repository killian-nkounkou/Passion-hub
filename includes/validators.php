<?php

function validateRegisterData(array $data): array
{
    $errors = []; 

    $username = trim($data['username'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $passwordConfirm = $data['password_confirm'] ?? '';

    if($username === '') {
        $errors['username'] = 'Le pseudo est obligatoire.';
    } elseif (mb_strlen($username) < 3) {
        $errors['username'] = 'Le pseudo doit contenir au moins 3 caractères.';
    }

    if ($email === '') {
        $errors['email'] = 'Le mail est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email'] = 'Le format du mail est invalide.';
    }

    if ($password === '') {
        $errors['password'] = 'Le mot de passe est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($passwordConfirm === '') {
        $errors['password_confirm'] = 'La confirmation du mot de passe est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
    }

    return $errors;
}
function validateLoginData(array $data): array
{
    $errors = [];

    $email = trim($data['email'] ?? '');
    $password = $data['email'] ?? '';

    if ($email === '') {
        $errors ['email'] = 'Le mail est obligatoire';
    }

    if ($password === '') {
        $errors ['password'] = 'Le mot de passe est obligatoire';
    }

    return $errors;

}