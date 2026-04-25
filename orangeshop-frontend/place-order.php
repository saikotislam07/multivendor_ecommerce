<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/api.php';

// Auth check
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    die('Unauthorized');
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    die('Cart empty');
}

$address = trim($_POST['address'] ?? '');
$paymentMethod = $_POST['payment_method'] ?? 'cod';

if ($paymentMethod !== 'cod') {
    die('Only COD is enabled right now');
}

/*
|--------------------------------------------------------------------------
| BUILD CART PAYLOAD
|--------------------------------------------------------------------------
*/
$cartItems = [];

foreach ($cart as $productId => $quantity) {

    $product = apiRequest("/products/$productId");

    if (!$product) {
        die("Product fetch failed for ID: $productId");
    }

    $cartItems[] = [
        'product_id' => (int)$productId,
        'seller_id'  => (int)$product['seller_id'],
        'price'      => (float)$product['price'],
        'quantity'   => (int)$quantity
    ];
}

/*
|--------------------------------------------------------------------------
| FINAL PAYLOAD
|--------------------------------------------------------------------------
*/
$payload = [
    'buyer_id'         => (int)$_SESSION['user']['id'],
    'payment_method'   => 'cod',
    'shipping_address' => $address,
    'cart'             => $cartItems
];

/*
|--------------------------------------------------------------------------
| DEBUG — SEE EXACTLY WHAT IS SENT
|--------------------------------------------------------------------------
*/
    echo "<pre>";
    echo "SENDING PAYLOAD TO /orders API\n";
    print_r($payload);
    echo "</pre>";

    $response = apiRequest('/orders', 'POST', $payload);
    
    if (!empty($response['stripe_redirect'])) {
    header('Location: ' . $response['stripe_redirect']);
    exit;
    }
    echo "<pre>";
    echo "API RESPONSE\n";
    print_r($response);
    echo "</pre>";

    if (!empty($response['success'])) {
        unset($_SESSION['cart']);
        header('Location: buyer/orders.php');
        exit;
    }

die('ORDER CREATION FAILED — see debug output above');
