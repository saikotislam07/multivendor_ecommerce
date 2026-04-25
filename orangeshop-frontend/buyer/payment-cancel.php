<?php
require_once '../config/config.php';
include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-md mx-auto bg-white p-6 mt-6 rounded text-center">
    <h2 class="text-xl font-bold text-red-600 mb-2">
        Payment Cancelled
    </h2>
    <p class="mb-4">Your payment was not completed.</p>

    <a href="/cart.php"
       class="bg-orange-600 text-white px-6 py-2 rounded">
        Back to Cart
    </a>
</div>

<?php include '../components/footer.php'; ?>
