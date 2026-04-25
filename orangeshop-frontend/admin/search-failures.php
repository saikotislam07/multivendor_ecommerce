<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

$terms = apiRequest('/admin/search/zero-results');

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-4xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-4">Zero-Result Searches</h2>

    <?php foreach ($terms as $t): ?>
        <div class="bg-white p-3 mb-2 rounded shadow flex justify-between">
            <span><?= htmlspecialchars($t['search_term']) ?></span>
            <span class="text-gray-500"><?= $t['count'] ?> times</span>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../components/footer.php'; ?>
