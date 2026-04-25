<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('seller');

// FETCH PENDING CANCELLATION REQUESTS FOR THIS SELLER
$requests = apiRequest('/cancellations?seller_id=' . $_SESSION['user']['id']);
include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container">
    <h2>Cancellation Requests</h2>

    <?php foreach ($requests as $r): ?>
        <div class="card mt-3">
            <p>Buyer Note: <?= htmlspecialchars($r['buyer_note']) ?></p>

            <form method="POST" action="respond-cancel.php">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">

                <textarea name="note" placeholder="Seller note"></textarea>

                <button name="status" value="approved" class="btn btn-primary">Approve</button>
                <button name="status" value="rejected" class="btn btn-outline">Reject</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../components/footer.php'; ?>
