<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('seller');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    apiRequest("/seller/orders/$id/cancel", 'POST', [
        'note' => $_POST['note']
    ]);
    header('Location: orders.php');
    exit;
}

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-md mx-auto bg-white p-6 mt-6 rounded">
    <h2 class="text-xl mb-4">Cancel Order #<?= $id ?></h2>

    <form method="post">
        <textarea name="note"
                  required
                  class="w-full border p-2 mb-4"
                  placeholder="Reason for cancellation"></textarea>

        <button class="bg-red-600 text-white w-full py-2 rounded">
            Confirm Cancellation
        </button>
    </form>
</div>

<?php include '../components/footer.php'; ?>
