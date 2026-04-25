<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('buyer');

// PROCESS CANCELLATION REQUEST POST SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    apiRequest('/cancellations', 'POST', [
        'order_id' => $_GET['id'],
        'note' => $_POST['note']
    ], true);

    header('Location: orders.php');
    exit;
}

// RENDER CANCELLATION REQUEST FORM
include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container max-w-md">
    <div class="card">
        <h2>Cancel Order</h2>

        <form method="POST">
            <label>Cancellation Note</label>
            <textarea name="note" required></textarea>

            <button class="btn btn-primary mt-3">Confirm Cancellation</button>
        </form>
    </div>
</div>

<?php include '../components/footer.php'; ?>
