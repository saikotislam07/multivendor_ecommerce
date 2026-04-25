<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/api.php';

requireAuth('admin');

// PUBLISH PRODUCT BY UPDATING STATUS VIA API
apiRequest(
    '/products?action=status',
    'PUT',
    [
        'id' => (int)$_POST['id'],
        'status' => 'published'
    ]
);

header('Location: dashboard.php');
exit;
