<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('seller');

$sellerId = $_SESSION['user']['id'];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

// FETCH ORDERS FOR THIS SELLER FROM API
$res = apiRequest("/orders?seller_id=$sellerId&page=$page&limit=$limit");
$orders = $res['orders'] ?? [];
$totalPages = $res['pages'] ?? 1;

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6 border-b pb-2">
        <h2 class="text-2xl font-bold text-orange-600">My Sales Orders</h2>
        <span class="text-gray-500 text-sm">Page <?= $page ?> of <?= $totalPages ?></span>
    </div>

    <div id="alert-container"></div>

    <?php if (!empty($orders)): ?>
        <div class="space-y-4">
            <?php foreach ($orders as $o): ?>
                <div class="bg-white p-4 rounded shadow border-l-4 border-orange-500 order-card" data-id="<?= (int)$o['id'] ?>">
                    <div class="flex flex-col md:flex-row justify-between items-start">
                        <div class="flex-1">
                            <div class="flex justify-between md:justify-start gap-4 items-center mb-2">
                                <p class="text-lg font-bold">Order #<?= (int)$o['id'] ?></p>
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded uppercase"><?= htmlspecialchars($o['payment_method']) ?></span>
                            </div>
                            
                            <p class="text-gray-700">Product: <strong class="text-gray-900"><?= htmlspecialchars($o['product_name'] ?? 'N/A') ?></strong></p>
                            <p class="text-gray-600 text-sm">Quantity: <?= (int)$o['quantity'] ?> units</p>
                            <p class="text-gray-600 text-sm italic">Ordered: <?= date('M d, Y', strtotime($o['created_at'])) ?></p>
                            
                            <div class="mt-3 p-2 bg-gray-50 rounded text-sm text-gray-600">
                                <strong>Shipping:</strong> <?= htmlspecialchars($o['shipping_address']) ?>
                            </div>
                        </div>

                        <div class="mt-4 md:mt-0 text-left md:text-right flex flex-col justify-between h-full">
                            <div>
                                <p class="text-2xl font-black text-orange-600">৳<?= number_format($o['total'], 2) ?></p>
                                <p class="text-sm font-bold mt-1">Status: <span class="status-text text-blue-600"><?= ucfirst($o['status']) ?></span></p>
                            </div>

                            <div class="mt-6 flex flex-col gap-2">
                                <!-- CONFIRMED → SHIP -->
                                <?php if ($o['status'] === 'confirmed'): ?>
                                    <button class="btn-ship bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow transition font-bold">
                                        Ship Order Now
                                    </button>
                                <?php endif; ?>

                                <!-- CANCEL REQUESTED Logic (If any) -->
                                <?php if ($o['status'] === 'pending'): ?>
                                    <p class="text-xs text-orange-500 italic">Waiting for Admin Confirmation</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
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
    <?php else: ?>
        <div class="bg-white p-12 rounded shadow text-center text-gray-500">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <p class="text-xl font-bold">No orders found</p>
            <p class="mt-1">Orders from customers will appear here once they are placed.</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    const alertBox = document.getElementById("alert-container");

    function showAlert(msg, type = "success") {
        const el = document.createElement("div");
        el.className = `mb-3 p-3 rounded ${type === "success" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800"}`;
        el.textContent = msg;
        alertBox.appendChild(el);
        setTimeout(() => el.remove(), 3000);
    }

    document.querySelectorAll(".order-card").forEach(card => {
        const id = card.dataset.id;
        const statusText = card.querySelector(".status-text");
        const noteInput = card.querySelector(".note-input");

        card.querySelector(".btn-ship")?.addEventListener("click", () => {
            updateStatus("shipped");
        });

        card.querySelector(".btn-accept")?.addEventListener("click", () => {
            updateStatus("cancelled_accepted");
        });

        card.querySelector(".btn-reject")?.addEventListener("click", () => {
            if (!noteInput.value.trim()) {
                showAlert("Note is required to reject cancellation", "error");
                return;
            }
            updateStatus("confirmed", noteInput.value);
        });

        function updateStatus(status, note = null) {
            fetch("/orange/php-backend/api/orders.php", {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    id: parseInt(id),
                    status: status,
                    note: note
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    statusText.textContent = status.replace('_', ' ').toUpperCase();
                    showAlert(`Order #${id} updated successfully`);
                    card.querySelectorAll("button, textarea").forEach(el => el.remove());
                } else {
                    showAlert(data.message || "Update failed", "error");
                }
            })
            .catch(() => showAlert("Network error", "error"));
        }
    });
});
</script>

<?php include '../components/footer.php'; ?>
