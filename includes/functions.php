<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');

}

function redirect(string $url):void
{
    header('Location: '. $url);
    exit;
}

function isUserLoggedIn(): bool 
{
    return isset($_SESSION['user']);
}

function requireLogin(): void 
{
    if (!isUserLoggedIn()) {
        redirct('auth.php');
    }
}

function getCurrentUserId(): ?int 
{
    return $_SESSION['user']['id'] ?? null;
}

function getCurrentUsername(): ?string
{
    return $_SESSION['user']['username'] ?? null;
}