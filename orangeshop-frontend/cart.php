<?php
require_once 'config/config.php';
require_once 'config/api.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} // ensure session is started

// Add/update products in cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['product_id'];
    $qty = max(1, (int)$_POST['quantity']); // minimum 1

    // Merge quantity if already exists
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = $qty;
    } else {
        $_SESSION['cart'][$id] += $qty;
    }

    header('Location: cart.php');
    exit;
}

// Fetch cart items
$items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $p = apiRequest("/products/$id");
        if ($p) { // ensure product exists
            $p['quantity'] = $qty;
            $p['subtotal'] = $qty * $p['price'];
            $total += $p['subtotal'];
            $items[] = $p;
        }
    }
}

include 'components/header.php';
include 'components/navbar.php';
?>

<div class="max-w-4xl mx-auto bg-white p-6 mt-6 rounded">
    <h2 class="text-xl font-bold mb-4">Your Cart</h2>

    <?php if (!empty($items)): ?>
        <?php foreach ($items as $item): ?>
            <div class="flex justify-between border-b py-2 items-center">
                <span><?= htmlspecialchars($item['title']) ?> × <?= $item['quantity'] ?></span>
                <span>৳<?= $item['subtotal'] ?></span>
                <form method="post" class="ml-4" action="cart-remove.php">
                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                    <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded text-sm">
                        Remove
                    </button>
                </form>
            </div>
        <?php endforeach; ?>

        <div class="text-right font-bold mt-4">
            Total: ৳<?= $total ?>
        </div>

        <div class="flex justify-between mt-6">
            <!-- Continue Shopping -->
            <a href="index.php"
               class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
                Continue Shopping
            </a>

            <!-- Proceed to Checkout -->
            <a href="checkout.php"
               class="bg-orange-600 text-white px-6 py-2 rounded hover:bg-orange-700">
                Proceed to Checkout
            </a>
        </div>

    <?php else: ?>
        <p class="text-center text-gray-500">Your cart is empty.</p>
        <div class="flex justify-center mt-4">
            <a href="index.php"
               class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
               Continue Shopping
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'components/footer.php'; ?>
