<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /alya-akademi/login.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header('Location: /alya-akademi/index.php');
        exit;
    }
}