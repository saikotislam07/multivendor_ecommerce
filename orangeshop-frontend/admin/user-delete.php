<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

$id = $_POST['id'] ?? null;
if ($id) {
        // DELETE USER RECORD VIA API
    apiRequest("/admin/users/$id", 'DELETE');
}

header('Location: users.php');
exit;
