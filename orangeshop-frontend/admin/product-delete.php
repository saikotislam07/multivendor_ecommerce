<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/api.php';

requireAuth('admin');

// DELETE PRODUCT VIA API CALL
apiRequest(
    '/products',
    'DELETE',
    [
        'id' => (int)$_POST['id'],
        'seller_id' => (int)$_POST['seller_id']
    ]
);

header('Location: products.php');
exit;
