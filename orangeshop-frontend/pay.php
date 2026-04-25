<?php
session_start();

// Ensure order exists
if (empty($_SESSION['order_payload']) || empty($_SESSION['pending_order_total'])) {
    die('Invalid payment session. Please go back to checkout.');
}

// Include Stripe publishable key
$stripeConfig = [
    'publishable_key' => 'pk_test_51SsfyIHHjeGQzbV2P58iDKth497q8uMjmik46lpewTMe2mHU6snH8F0OVsk34yrqiE753rLfq5hEBwGBwtrH3YtP000H2XXKdY' // your Stripe key
];

// Amount from session
$totalAmount = $_SESSION['pending_order_total']; // e.g., 345.00 USD
$formattedAmount = number_format($totalAmount, 2);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Card Payment</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        #card-element {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        #payBtn {
            background: #ff6600;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        #amount {
            font-size: 18px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Pay with Card</h2>

<div id="amount">Amount to Pay ৳: <?= $formattedAmount ?></div>

<div id="card-element"></div>
<button id="payBtn">Pay Now</button>

<div id="payment-message" style="color:red; margin-top:10px;"></div>

<script>
const stripe = Stripe("<?= $stripeConfig['publishable_key'] ?>");
const elements = stripe.elements();
const card = elements.create('card');
card.mount('#card-element');

let clientSecret;

// Fetch or create PaymentIntent dynamically
async function fetchPaymentIntent() {
    const res = await fetch('payment.php');
    const data = await res.json();

    if (!data.success) {
        document.getElementById('payment-message').textContent = data.error;
        document.getElementById('payBtn').disabled = true;
        return;
    }

    clientSecret = data.clientSecret;
}

fetchPaymentIntent();

document.getElementById('payBtn').addEventListener('click', async () => {
    if (!clientSecret) return;

    const payBtn = document.getElementById('payBtn');
    payBtn.disabled = true;

    const {error, paymentIntent} = await stripe.confirmCardPayment(clientSecret, {
        payment_method: {
            card,
            billing_details: {
                name: "<?= addslashes($_SESSION['user']['name']) ?>",
                email: "<?= addslashes($_SESSION['user']['email']) ?>",
                address: {
                    line1: "<?= addslashes($_SESSION['order_payload']['shipping_address']) ?>",
                    city: "Dhaka",
                    postal_code: "12345", // dummy postal code accepted by Stripe
                    country: "BD"
                }
            }
        }
    });

    if (error) {
        document.getElementById('payment-message').textContent = error.message;
        payBtn.disabled = false;
    } else if (paymentIntent.status === 'succeeded') {
        // Payment succeeded, redirect to backend to create orders
        window.location.href = 'payment_success.php';
    }
});
</script>

</body>
</html>
