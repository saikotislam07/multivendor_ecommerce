<?php
/**
 * ============================================================
 * FILE: api/payments_success.php
 * PURPOSE: Stripe Payment Success Handler (Stub)
 * ============================================================
 * 
 * Placeholder handler for post-Stripe payment processing.
 * Validates session, prevents duplicate processing, and
 * redirects to buyer orders page. Actual order creation
 * is handled by the frontend payment_success.php file.
 */
session_start();
require_once '../config/database.php';
require_once '../models/Order.php';
require_once '../models/ParentOrder.php';

if (empty($_SESSION['order_payload']) || empty($_SESSION['stripe_intent'])) {
    die('Invalid session');
}

// PREVENT DUPLICATE PROCESSING
if (!empty($_SESSION['order_completed'])) {
    die('Order already processed');
}

$payload = $_SESSION['order_payload'];

// CREATE ORDER VIA SAME LOGIC AS COD
// PAYMENT_STATUS = PAID
// STRIPE_PAYMENT_INTENT SAVED

$_SESSION['order_completed'] = true;
// CLEAR SESSION DATA AFTER PROCESSING
unset($_SESSION['order_payload'], $_SESSION['stripe_intent'], $_SESSION['total_amount']);

header('Location: /orangeshop-frontend/buyer/orders.php');
exit;
