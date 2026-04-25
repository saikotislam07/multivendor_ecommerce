<?php
/**
 * ============================================================
 * FILE: stripe.php
 * PURPOSE: Stripe Payment Gateway Configuration
 * ============================================================
 * 
 * Stores Stripe API keys (test mode) used for card payments.
 * - secret_key:      Used server-side to create PaymentIntents
 * - publishable_key: Used client-side for Stripe.js Elements
 * 
 * NOTE: These are TEST keys. Replace with live keys for production.
 */
require_once __DIR__ . '/../vendor/autoload.php';

return [
    'secret_key' => 'sk_test_51SsfyIHHjeGQzbV2LHGkcIHnIJo9Rde6CzbjG1a3TMgCcj2iaWZTkYrolmzpecyQMh9B5HExAi7FFBBRHYOW8fvY00wrLCTvYc',
    'publishable_key' => 'pk_test_51SsfyIHHjeGQzbV2P58iDKth497q8uMjmik46lpewTMe2mHU6snH8F0OVsk34yrqiE753rLfq5hEBwGBwtrH3YtP000H2XXKdY'
];
