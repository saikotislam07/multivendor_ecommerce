<?php
session_start();

require '../php-backend/bootstrap.php';
require '../php-backend/config/database.php';
require '../php-backend/models/Order.php';
require '../php-backend/models/ParentOrder.php';
require_once __DIR__ . '/../php-backend/vendor/autoload.php';

use Stripe\Stripe;
use Stripe\PaymentIntent;

// Set Stripe secret key
Stripe::setApiKey('sk_test_51SsfyIHHjeGQzbV2LHGkcIHnIJo9Rde6CzbjG1a3TMgCcj2iaWZTkYrolmzpecyQMh9B5HExAi7FFBBRHYOW8fvY00wrLCTvYc');

// Validate session
if (empty($_SESSION['order_payload']) || empty($_SESSION['stripe_intent'])) {
    die('Invalid payment session');
}

// Prevent duplicate processing
if (!empty($_SESSION['order_completed'])) {
    die('Order already processed');
}

// Retrieve PaymentIntent from Stripe
$intent = PaymentIntent::retrieve($_SESSION['stripe_intent']);

if ($intent->status !== 'succeeded') {
    die('Payment not completed yet');
}

// DB setup
$db = (new Database())->getConnection();
$order = new Order($db);
$parentOrder = new ParentOrder($db);

$data = $_SESSION['order_payload'];

/* -----------------------------
   CREATE PARENT ORDER
------------------------------*/
$parentOrderId = $parentOrder->create([
    'buyer_id'      => $data['buyer_id'],
    'grand_total'   => $intent->amount / 100,
    'status'        => 'pending',
    'payment_status'=> 'paid'
]);

/* -----------------------------
   CREATE CHILD ORDERS
------------------------------*/
foreach ($data['cart'] as $item) {
    $order->parent_order_id   = $parentOrderId;
    $order->buyer_id          = $data['buyer_id'];
    $order->seller_id         = $item['seller_id'];
    $order->product_id        = $item['product_id'];
    $order->quantity          = $item['quantity'];
    $order->total             = $item['price'] * $item['quantity'];
    $order->payment_method    = 'card';
    $order->status            = 'pending';
    $order->shipping_address  = $data['shipping_address'];
    $order->create();
}

/* -----------------------------
   CLEANUP SESSION
------------------------------*/
$_SESSION['order_completed'] = true;
unset(
    $_SESSION['order_payload'],
    $_SESSION['stripe_intent'],
    $_SESSION['pending_order_total'],
    $_SESSION['cart'],
    $_SESSION['order_token']
);
$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Payment successful! Your order has been placed.'
];
// Redirect to buyer orders
header('Location: buyer/orders.php');
exit;
