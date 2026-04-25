<?php
header("Content-Type: application/json");
session_start();

require_once '../../config/stripe.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['cart']) || empty($data['buyer_id'])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid payload"]);
    exit;
}

$lineItems = [];

foreach ($data['cart'] as $item) {
    $lineItems[] = [
        'price_data' => [
            'currency' => 'usd',
            'product_data' => [
                'name' => $item['title'],
            ],
            'unit_amount' => (int) ($item['price'] * 100),
        ],
        'quantity' => $item['quantity'],
    ];
}

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => $lineItems,
    'mode' => 'payment',
    'success_url' => 'http://localhost/orange/frontend/payment-success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url'  => 'http://localhost/orange/frontend/cart.php',
    'metadata' => [
        'buyer_id' => $data['buyer_id']
    ]
]);

echo json_encode([
    'url' => $session->url
]);
