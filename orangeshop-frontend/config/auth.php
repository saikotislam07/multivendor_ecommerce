<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAuth($role = null)
{
    // 🔴 NOT LOGGED IN → LOGIN PAGE
    if (empty($_SESSION['user'])) {
        header('Location: /orange/orangeshop-frontend/auth/login.php');
        exit;
    }

    // 🔴 LOGGED IN BUT ROLE MISMATCH → ACCESS DENIED
    if ($role && $_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        echo 'Access denied';
        exit;
    }
}

function currentUser()
{
    return $_SESSION['user'] ?? null;
}
