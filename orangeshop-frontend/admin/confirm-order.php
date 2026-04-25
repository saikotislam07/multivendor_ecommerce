<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

apiRequest('/orders', 'PUT', [
    'id' => $_POST['id'],
    'status' => 'confirmed'
]);

header('Location: orders.php');
exit;
