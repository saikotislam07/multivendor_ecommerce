<?php
require_once 'config/config.php';
require_once 'config/api.php';

$q = trim($_GET['q'] ?? '');
$results = [];

if ($q !== '') {
    $results = apiRequest('/search', 'GET', [
        'q' => $q
    ]);
}

include 'components/header.php';
include 'components/navbar.php';
?>

<div class="max-w-6xl mx-auto p-6">

    <h2 class="text-2xl font-bold mb-4">
        Search Results for "<?= htmlspecialchars($q) ?>"
    </h2>

    <?php if (empty($results)): ?>
        <p class="text-gray-500">No products found.</p>
    <?php else: ?>
        <div class="grid grid-cols-4 gap-4">
            <?php foreach ($results as $p): ?>
                <a href="product.php?id=<?= $p['id'] ?>"
                   class="bg-white p-4 rounded shadow hover:shadow-lg">
                    <h3 class="font-semibold"><?= htmlspecialchars($p['title']) ?></h3>
                    <p class="text-orange-600">৳<?= $p['price'] ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php include 'components/footer.php'; ?>
