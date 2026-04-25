<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

$id   = $_GET['id'] ?? null;
$role = $_GET['role'] ?? null;

if ($id && $role) {
    apiRequest("/admin/users/$id/role", 'PUT', [
        'role' => $role
    ]);
}

header('Location: users.php');
exit;
