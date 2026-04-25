<?php
require_once 'config/config.php';
require_once 'config/api.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$product = apiRequest("/products/$id");

$stock = (int)($product['stock'] ?? 0);

include 'components/header.php';
include 'components/navbar.php';
?>

<div class="max-w-4xl mx-auto bg-white p-6 mt-6 rounded">
    <h1 class="text-2xl font-bold mb-2"><?= htmlspecialchars($product['title']) ?></h1>

    <p class="text-gray-600 mb-4">
        <?= htmlspecialchars($product['description']) ?>
    </p>

    <p class="text-xl font-semibold mb-2">
        ৳<?= number_format((float)$product['price'], 2) ?>
    </p>

    <!-- STOCK DISPLAY -->
    <p class="mb-4">
        <strong>Available Quantity:</strong>
        <?php if ($stock > 0): ?>
            <span class="text-green-600"><?= $stock ?> in stock</span>
        <?php else: ?>
            <span class="text-red-600">Out of stock</span>
        <?php endif; ?>
    </p>

    <!-- ADD TO CART -->
    <?php if ($stock > 0): ?>
        <form method="post" action="cart.php">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

            <input
                type="number"
                name="quantity"
                value="1"
                min="1"
                max="<?= $stock ?>"
                class="border p-2 w-24 mb-4"
                required
            >

            <button class="bg-orange-600 text-white px-6 py-2 rounded">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <button
            class="bg-gray-400 text-white px-6 py-2 rounded cursor-not-allowed"
            disabled
        >
            Out of Stock
        </button>
    <?php endif; ?>
</div>

<?php include 'components/footer.php'; ?>
