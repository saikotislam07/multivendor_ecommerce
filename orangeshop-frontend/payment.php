<?php
session_start();

// Include backend bootstrap and Stripe
require_once __DIR__ . '/../php-backend/bootstrap.php';
require_once __DIR__ . '/../php-backend/vendor/autoload.php';

use Stripe\Stripe;
use Stripe\PaymentIntent;

// Set Stripe secret key
Stripe::setApiKey('sk_test_51SsfyIHHjeGQzbV2LHGkcIHnIJo9Rde6CzbjG1a3TMgCcj2iaWZTkYrolmzpecyQMh9B5HExAi7FFBBRHYOW8fvY00wrLCTvYc');

// Validate session
if (empty($_SESSION['order_payload']) || empty($_SESSION['pending_order_total'])) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid payment session'
    ]);
    exit;
}

$amount = (int) ($_SESSION['pending_order_total'] * 100); // cents

try {
    // Reuse PaymentIntent if already exists
    if (!empty($_SESSION['stripe_intent'])) {
        $paymentIntent = PaymentIntent::retrieve($_SESSION['stripe_intent']);
    } else {
        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'BDT',
            'automatic_payment_methods' => ['enabled' => true],
        ]);
        $_SESSION['stripe_intent'] = $paymentIntent->id;
    }

    echo json_encode([
        'success' => true,
        'clientSecret' => $paymentIntent->client_secret
    ]);

} catch (\Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
