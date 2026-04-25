<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('seller');

apiRequest('/cancellations', 'PUT', [
    'id' => $_POST['id'],
    'status' => $_POST['status'],
    'note' => $_POST['note']
]);

header('Location: cancellations.php');
exit;
