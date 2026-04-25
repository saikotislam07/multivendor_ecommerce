<?php
session_start();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require_once '../config/config.php';
require_once '../config/api.php';

requireAuth('buyer');

//FETCH BUYER ORDERS (API IS ROLE-AWARE)                                    

$buyerId = $_SESSION['user']['id'];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

$res = apiRequest("/orders?buyer_id=$buyerId&page=$page&limit=$limit");
$orders = $res['orders'] ?? [];
$totalPages = $res['pages'] ?? 1;

// HANDLE CANCELLATION REQUEST                                               
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = (int) $_POST['order_id'];
    $note = trim($_POST['cancellation_note'] ?? '');

    $updateResponse = apiRequest(
        '/orders',
        'PUT',
        [
            'id'     => $orderId,
            'status' => 'cancelled',
            'note'   => $note
        ]
    );

    if (!empty($updateResponse['success'])) {
        header('Location: orders.php?page=' . $page);
        exit;
    } else {
        $error = 'Cancellation request failed.';
    }
}

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container max-w-4xl mx-auto mt-6 px-4">
    <div class="flex justify-between items-center mb-6 border-b pb-2">
        <h2 class="text-2xl font-bold text-orange-600">My Orders</h2>
        <span class="text-gray-500 text-sm">Page <?= $page ?> of <?= $totalPages ?></span>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="bg-white p-6 rounded shadow text-center text-gray-500">
            <p class="text-lg font-medium">You have no orders yet.</p>
            <p class="text-sm">Start shopping to place your first order.</p>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $o): ?>
                <div class="bg-white p-4 rounded shadow border-l-4 border-orange-500 order-card" data-id="<?= (int)$o['id'] ?>">

                    <div class="flex flex-col md:flex-row justify-between mb-4">
                        <div>
                            <p class="text-lg"><strong>Order #<?= (int)$o['id'] ?></strong></p>
                            <p class="text-gray-600">Product: <strong class="text-gray-800"><?= htmlspecialchars($o['product_name'] ?? 'N/A') ?></strong></p>
                            <p class="text-gray-600 text-sm">Quantity: <?= (int)$o['quantity'] ?></p>
                            <p class="text-gray-600 text-sm">Date: <?= date('M d, Y', strtotime($o['created_at'])) ?></p>
                        </div>
                        <div class="mt-2 md:mt-0 text-left md:text-right">
                            <p class="text-xl font-bold text-orange-600">৳<?= number_format($o['total'], 2) ?></p>
                            <p class="text-sm">Status: <span class="font-bold status-text text-green-600"><?= ucfirst($o['status']) ?></span></p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded mb-4 text-sm">
                        <p class="text-gray-600 mb-1"><strong>Shipping:</strong> <?= htmlspecialchars($o['shipping_address']) ?></p>
                        <p class="text-gray-600"><strong>Payment:</strong> <?= ucfirst($o['payment_method']) ?></p>
                    </div>

                    <?php

                    // Order Tracking Progress Bar
                    $statusSteps = ['pending', 'confirmed', 'shipped', 'delivered'];
                    $currentStatus = $o['status'];
                    ?>
                    <div class="tracking mb-6">
                        <?php foreach ($statusSteps as $step): ?>
                            <div class="step <?= $step === $currentStatus || (array_search($step,$statusSteps) < array_search($currentStatus,$statusSteps)) ? 'active' : '' ?>">
                                <?= ucfirst($step) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-4 items-center">
                        <?php if (!empty($o['tracking_number'])): ?>
                            <div class="bg-blue-50 text-blue-700 px-3 py-1 rounded text-sm border border-blue-100 italic">
                                Tracking #: <?= htmlspecialchars($o['tracking_number']) ?>
                            </div>
                        <?php endif; ?>

                        <!-- Invoice Download -->
                        <a href="/orange/orangeshop-frontend/buyer/invoice.php?id=<?= (int)$o['id'] ?>"
                           class="bg-gray-100 text-gray-700 hover:bg-gray-200 px-4 py-2 rounded text-sm border border-gray-200 transition">
                            Download Invoice
                        </a>

                        <?php if ($o['status'] === 'shipped'): ?>
                            <button class="got-product-btn bg-green-600 text-white hover:bg-green-700 px-4 py-2 rounded text-sm shadow transition">
                                Got the Product
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Cancellation Form -->
                    <?php if ($o['status'] === 'pending'): ?>
                        <details class="mt-4 border-t pt-4">
                            <summary class="text-sm text-red-600 cursor-pointer font-medium hover:underline">Cancel Order?</summary>
                            <form method="POST" class="mt-3">
                                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                                <textarea
                                    name="cancellation_note"
                                    rows="2"
                                    placeholder="Reason for cancellation (optional)"
                                    class="w-full border rounded p-2 text-sm focus:ring-red-500 focus:border-red-500"
                                ></textarea>
                                <button class="mt-2 bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded text-sm transition">
                                    Confirm Cancellation
                                </button>
                            </form>
                        </details>
                    <?php endif; ?>

                    <?php if ($o['status'] === 'cancelled' && !empty($o['cancellation_note'])): ?>
                        <div class="bg-red-50 border-l-4 border-red-500 p-3 mt-4 text-sm rounded">
                            <p class="text-red-700 font-bold mb-1">Cancellation Note:</p>
                            <p class="text-red-600 italic"><?= htmlspecialchars($o['cancellation_note']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination Bar -->
        <div class="flex justify-center items-center gap-2 mt-8 mb-12">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition text-sm font-bold">&larr;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" 
                   class="px-4 py-1 rounded transition text-sm <?= $i === $page ? 'bg-orange-600 text-white font-bold' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition text-sm font-bold">&rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>v>

<style>

//  Tracking Progress Bar Styling

.tracking {
    display: flex;
    justify-content: space-between;
    margin: 10px 0;
}
.step {
    flex: 1;
    text-align: center;
    padding: 6px 0;
    border-bottom: 3px solid #ccc;
    color: #999;
    position: relative;
    font-size: 14px;
}
.step.active {
    border-bottom: 3px solid #4CAF50;
    color: #4CAF50;
    font-weight: bold;
}
.step.active::before {
    content: "✔";
    position: absolute;
    top: -14px;
    left: 50%;
    transform: translateX(-50%);
    color: #4CAF50;
    font-size: 12px;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", () => {

    // Handle "Got the Product" button
    document.querySelectorAll(".got-product-btn").forEach(button => {
        button.addEventListener("click", () => {
            const card = button.closest(".order-card");
            const orderId = card.dataset.id;
            const statusText = card.querySelector(".status-text");
            const trackingSteps = card.querySelectorAll(".step");

            button.disabled = true; // prevent multiple clicks

            fetch("/orange/php-backend/api/orders.php", {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id: parseInt(orderId), status: "delivered" })
            })
            .then(res => {
                if (!res.ok) {
                    throw new Error("HTTP error " + res.status);
                }
                return res.json();
            })
            .then(data => {
                if (!data.success) {
                    alert(data.message || "Failed to mark as delivered");
                    button.disabled = false;
                    return;
                }

                statusText.textContent = "Delivered";

                // Update progress bar to final state
                trackingSteps.forEach(step => step.classList.add("active"));

                // Remove button
                button.remove();

                //  Keep frontend & backend perfectly in sync
                setTimeout(() => location.reload(), 500);
            })
            .catch(err => {
                console.error(err);
                alert("Network error");
                button.disabled = false;
            });
        });
    });

});
</script>

<?php include '../components/footer.php'; ?>
