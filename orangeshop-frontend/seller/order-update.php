<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('seller');

$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if (!$id || $action !== 'ship') {
    header('Location: orders.php');
    exit;
}

apiRequest("/seller/orders/$id/ship", 'POST', [
    'tracking_number' => 'TRK' . time()
]);

header('Location: orders.php');
exit;
