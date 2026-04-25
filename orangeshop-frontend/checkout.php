<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/config.php';
require_once 'config/api.php';

// Buyer auth check
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'buyer') {
    header('Location: /orange/orangeshop-frontend/auth/login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($cart)) {
        die('Your cart is empty.');
    }
// Build base payload
$payload = [
    'buyer_id'         => $_SESSION['user']['id'],
    'payment_method'   => $_POST['payment_method'] ?? 'cod',
    'shipping_address' => trim($_POST['address']),
    'cart'             => []
];

// Build cart from API and calculate total
$totalAmount = 0; // initialize total
foreach ($cart as $productId => $quantity) {
    $product = apiRequest("/products/$productId");

    if (!$product) {
        die("Failed to fetch product ID $productId");
    }

    $payload['cart'][] = [
        'product_id' => $productId,
        'seller_id'  => $product['seller_id'],
        'price'      => $product['price'],
        'quantity'   => $quantity
    ];

    // Add to total
    $totalAmount += $product['price'] * $quantity;
}

// Save in session for payment page (card)
$_SESSION['order_payload'] = $payload;
$_SESSION['pending_order_total'] = $totalAmount;
$_SESSION['order_token'] = bin2hex(random_bytes(16));

    /* ==============================
       COD FLOW → CREATE ORDER NOW
    ===============================*/
    if ($payload['payment_method'] === 'cod') {

        $response = apiRequest('/orders', 'POST', $payload);

        if (!empty($response['success'])) {
            unset($_SESSION['cart']);
            header('Location: buyer/orders.php');
            exit;
        }

        $error = $response['message'] ?? 'COD order creation failed.';
    }

    /* ==============================
       CARD FLOW → PAY FIRST
    ===============================*/

    if ($payload['payment_method'] === 'card') {

        // USE SAME SESSION KEY EVERYWHERE
        $_SESSION['order_payload'] = $payload;

        // Prevent duplicate submissions
        $_SESSION['order_token'] = bin2hex(random_bytes(16));

        header('Location: pay.php');
        exit;
    }

}

include 'components/header.php';
include 'components/navbar.php';
?>

<div class="max-w-lg mx-auto mt-6 bg-white p-6 rounded">
    <h2 class="text-xl mb-4">Checkout</h2>

    <?php if (!empty($error)): ?>
        <p class="text-red-500 mb-4"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="block mb-1">Shipping Address</label>
            <textarea name="address" required class="w-full border p-2" rows="4"></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Select Payment Method</label>
            <select name="payment_method" class="w-full border p-2">
                <option value="cod">Cash on Delivery</option>
                <option value="card">Card</option>
            </select>
        </div>

        <button class="bg-orange-600 text-white w-full py-2 rounded">
            Place Order
        </button>
    </form>
</div>

<?php include 'components/footer.php'; ?>
