<?php
/**
 * ============================================================
 * FILE: api/create_payment_intent.php
 * PURPOSE: Stripe PaymentIntent Creator
 * ============================================================
 * 
 * Called by pay.php frontend to create a Stripe PaymentIntent.
 * Reads cart items from session, calculates total, creates
 * intent in BDT currency, stores intent ID in session, and
 * returns the clientSecret for Stripe.js confirmation.
 */
session_start();
require '../bootstrap.php';
header('Content-Type: application/json');

// VALIDATE THAT ORDER PAYLOAD EXISTS IN SESSION
if (empty($_SESSION['order_payload'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid session']);
    exit;
}

// CALCULATE TOTAL AMOUNT IN BDT
$total = 0;
foreach ($_SESSION['order_payload']['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// CREATE STRIPE PAYMENT INTENT WITH TOTAL AMOUNT
$intent = \Stripe\PaymentIntent::create([
    'amount' => $total * 100,
    'currency' => 'BDT',
]);

// TEMPORARILY STORE STRIPE DATA IN SESSION
$_SESSION['stripe_intent'] = $intent->id;
$_SESSION['stripe_client_secret'] = $intent->client_secret;

echo json_encode([
    'clientSecret' => $intent->client_secret
]);
