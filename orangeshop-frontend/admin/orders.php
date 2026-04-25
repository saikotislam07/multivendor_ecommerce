<?php
session_start();
require_once '../config/config.php';
require_once '../config/api.php';

requireAuth('admin'); // Only admins

$pendingPage = isset($_GET['p_page']) ? (int)$_GET['p_page'] : 1;
$confirmedPage = isset($_GET['c_page']) ? (int)$_GET['c_page'] : 1;
$limit = 10;

// FETCH PENDING ORDERS WITH PAGINATION
$pendingRes = apiRequest("/orders?status=pending&page=$pendingPage&limit=$limit");
$pendingOrders = $pendingRes['orders'] ?? [];
$pendingTotalPages = $pendingRes['pages'] ?? 1;

// FETCH CONFIRMED ORDERS WITH PAGINATION
$confirmedRes = apiRequest("/orders?status=confirmed&page=$confirmedPage&limit=$limit");
$confirmedOrders = $confirmedRes['orders'] ?? [];
$confirmedTotalPages = $confirmedRes['pages'] ?? 1;

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container max-w-5xl mx-auto mt-6 mb-12 px-4">
    <div id="alert-container"></div>

    <!-- PENDING ORDERS SECTION -->
    <div class="flex justify-between items-center border-b pb-2 mb-4">
        <h2 class="text-2xl font-bold text-orange-600">Pending Orders</h2>
        <span class="text-gray-500 text-sm">Page <?= $pendingPage ?> of <?= $pendingTotalPages ?></span>
    </div>

    <?php if (empty($pendingOrders)): ?>
        <div class="bg-white p-6 rounded shadow text-center text-gray-500 mb-8">
            <p>No pending orders for confirmation.</p>
        </div>
    <?php else: ?>
        <div class="mb-4">
            <?php foreach ($pendingOrders as $o): ?>
                <div class="bg-white p-4 mb-4 rounded shadow border-l-4 border-yellow-400 order-card flex flex-col md:flex-row justify-between" data-id="<?= (int)$o['id'] ?>">
                    <div>
                        <p class="text-lg"><strong>Order #<?= (int)$o['id'] ?></strong> | Status: <span class="font-semibold text-yellow-600 status-text"><?= ucfirst($o['status']) ?></span></p>
                        <p class="text-gray-600 mt-1">Buyer: <strong><?= htmlspecialchars($o['buyer_name'] ?? $o['buyer_id']) ?></strong> | Seller: <strong><?= htmlspecialchars($o['seller_name'] ?? $o['seller_id']) ?></strong></p>
                        <p class="text-gray-600">Product: <?= htmlspecialchars($o['product_name'] ?? $o['product_id']) ?> (x<?= (int)$o['quantity'] ?>)</p>
                        <p class="text-gray-600 text-sm mt-1">Shipping: <?= htmlspecialchars($o['shipping_address']) ?></p>
                    </div>
                    <div class="mt-3 md:mt-0 text-left md:text-right flex flex-col justify-between">
                        <div>
                            <p class="text-xl font-bold text-orange-600">৳<?= number_format($o['total'], 2) ?></p>
                            <p class="text-xs text-gray-500 rounded bg-gray-100 px-2 py-1 uppercase inline-block mt-1"><?= htmlspecialchars($o['payment_method']) ?></p>
                        </div>
                        <div class="mt-4 flex flex-col gap-2">
                            <input type="text" class="note-input w-full md:w-auto border border-gray-300 rounded px-2 py-1 text-sm" placeholder="Optional rejection note">
                            <div class="flex gap-2 justify-end">
                                <button class="btn-confirm bg-green-600 text-white py-1 px-4 rounded hover:bg-green-700 shadow-sm transition">Confirm</button>
                                <button class="btn-reject bg-red-600 text-white py-1 px-4 rounded hover:bg-red-700 shadow-sm transition">Reject</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pending Pagination -->
        <div class="flex justify-center items-center gap-2 mb-12">
            <?php if ($pendingPage > 1): ?>
                <a href="?p_page=<?= $pendingPage - 1 ?>&c_page=<?= $confirmedPage ?>" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition text-sm">&larr;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $pendingTotalPages; $i++): ?>
                <a href="?p_page=<?= $i ?>&c_page=<?= $confirmedPage ?>" 
                   class="px-3 py-1 rounded transition text-sm <?= $i === $pendingPage ? 'bg-orange-600 text-white font-bold' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($pendingPage < $pendingTotalPages): ?>
                <a href="?p_page=<?= $pendingPage + 1 ?>&c_page=<?= $confirmedPage ?>" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition text-sm">&rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- CONFIRMED ORDERS SECTION -->
    <div class="flex justify-between items-center border-b pb-2 mb-4">
        <h2 class="text-2xl font-bold text-green-600">Confirmed Orders</h2>
        <span class="text-gray-500 text-sm">Page <?= $confirmedPage ?> of <?= $confirmedTotalPages ?></span>
    </div>

    <?php if (empty($confirmedOrders)): ?>
        <div class="bg-white p-6 rounded shadow text-center text-gray-500 mb-8">
            <p>No confirmed orders to show.</p>
        </div>
    <?php else: ?>
        <div class="grid gap-4 md:grid-cols-2 mb-4">
            <?php foreach ($confirmedOrders as $o): ?>
                <div class="bg-white p-4 rounded shadow border-l-4 border-green-500 flex flex-col justify-between">
                    <div>
                        <p class="text-md"><strong>Order #<?= (int)$o['id'] ?></strong> | <span class="font-semibold text-green-600"><?= ucfirst($o['status']) ?></span></p>
                        <p class="text-gray-600 mt-1 text-sm">Buyer: <strong><?= htmlspecialchars($o['buyer_name'] ?? $o['buyer_id']) ?></strong></p>
                        <p class="text-gray-600 text-sm">Product: <?= htmlspecialchars($o['product_name'] ?? $o['product_id']) ?> (x<?= (int)$o['quantity'] ?>)</p>
                    </div>
                    <div class="mt-3 border-t pt-2 flex justify-between items-center">
                        <p class="font-bold text-orange-600">৳<?= number_format($o['total'], 2) ?></p>
                        <p class="text-xs text-gray-500 italic">Confirmed: <?= date('M d, Y H:i', strtotime($o['updated_at'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Confirmed Pagination -->
        <div class="flex justify-center items-center gap-2">
            <?php if ($confirmedPage > 1): ?>
                <a href="?p_page=<?= $pendingPage ?>&c_page=<?= $confirmedPage - 1 ?>" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition text-sm">&larr;</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $confirmedTotalPages; $i++): ?>
                <a href="?p_page=<?= $pendingPage ?>&c_page=<?= $i ?>" 
                   class="px-3 py-1 rounded transition text-sm <?= $i === $confirmedPage ? 'bg-green-600 text-white font-bold' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($confirmedPage < $confirmedTotalPages): ?>
                <a href="?p_page=<?= $pendingPage ?>&c_page=<?= $confirmedPage + 1 ?>" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 transition text-sm">&rarr;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const alertContainer = document.getElementById("alert-container");

    function showAlert(message, type = "success") {
        const div = document.createElement("div");
        div.className = `alert alert-${type} mb-4`;
        div.textContent = message;
        alertContainer.appendChild(div);
    }

    document.querySelectorAll(".order-card").forEach(card => {
        const orderId = card.dataset.id;
        const confirmBtn = card.querySelector(".btn-confirm");
        const rejectBtn = card.querySelector(".btn-reject");
        const noteInput = card.querySelector(".note-input");

        confirmBtn?.addEventListener("click", () => updateStatus("confirmed"));
        rejectBtn?.addEventListener("click", () => updateStatus("cancelled"));

        function updateStatus(status) {
            fetch("/orange/php-backend/api/orders.php", {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    id: parseInt(orderId),
                    status: status,
                    note: status === "cancelled" ? noteInput.value : null
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert(`Order #${orderId} ${status} successfully! Page will refresh...`);
                    // Refresh after a small delay to show the alert
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showAlert(data.message || "Failed to update status", "error");
                }
            })
            .catch(err => {
                console.error(err);
                showAlert("Network error", "error");
            });
        }
    });
});
</script>

<?php include '../components/footer.php'; ?>
