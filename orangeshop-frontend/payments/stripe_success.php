<?php
session_start();
require_once '../config/database.php';
require_once '../models/Order.php';
require_once '../models/ParentOrder.php';

$orderPayload = $_SESSION['pending_order'] ?? null;
$totalAmount  = $_SESSION['pending_order_total'] ?? null;

if (!$orderPayload || empty($_SESSION['stripe_intent'])) {
    die('Invalid payment session');
}

// Prevent duplicate submission
if (!empty($_SESSION['order_completed'])) {
    die('Order already processed');
}

$db = (new Database())->getConnection();
$order = new Order($db);
$parentOrder = new ParentOrder($db);

$buyerId = (int)$orderPayload['buyer_id'];

// Create parent order
$parentOrderId = $parentOrder->create([
    'buyer_id'    => $buyerId,
    'grand_total' => $totalAmount,
    'status'      => 'paid'
]);

foreach ($orderPayload['cart'] as $item) {
    $order->parent_order_id   = $parentOrderId;
    $order->buyer_id          = $buyerId;
    $order->seller_id         = $item['seller_id'];
    $order->product_id        = $item['product_id'];
    $order->quantity          = $item['quantity'];
    $order->total             = $item['price'] * $item['quantity'];
    $order->payment_method    = 'card';
    $order->payment_status    = 'paid';
    $order->shipping_address  = $orderPayload['shipping_address'];
    $order->stripe_intent     = $_SESSION['stripe_intent'];
    $order->status            = 'pending';

    if (!$order->create()) {
        die('Order creation failed');
    }
}

// ✅ mark completed
$_SESSION['order_completed'] = true;

// cleanup
unset(
    $_SESSION['pending_order'],
    $_SESSION['pending_order_total'],
    $_SESSION['stripe_intent'],
    $_SESSION['cart']
);

header('Location: /orangeshop-frontend/buyer/orders.php');
exit;
