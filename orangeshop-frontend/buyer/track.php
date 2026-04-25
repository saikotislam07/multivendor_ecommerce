<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('buyer');

// FETCH ORDER DETAILS BY ID FOR TRACKING
$order = apiRequest('/orders/' . $_GET['id']);
include '../components/header.php';
include '../components/navbar.php';
require_once '../components/order-tracker.php';

?>

<div class="container max-w-lg">
    <!-- DISPLAY ORDER TRACKING PROGRESS -->
    <div class="card">
        <h2>Order Tracking</h2>
<?php renderTracker($order['status']); ?>
        <ul class="mt-4">
            <li class="<?= $order['status'] >= 'pending' ? 'font-bold' : '' ?>">Pending</li>
            <li class="<?= $order['status'] >= 'confirmed' ? 'font-bold' : '' ?>">Confirmed</li>
            <li class="<?= $order['status'] === 'shipped' ? 'font-bold' : '' ?>">Shipped</li>
        </ul>

        <?php if ($order['status'] === 'pending'): ?>
            <a href="cancel.php?id=<?= $order['id'] ?>" class="btn btn-outline mt-4">
                Request Cancellation
            </a>
        <?php endif; ?>
    </div>
</div>

<?php include '../components/footer.php'; ?>
