<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('seller');

// SETUP PAGINATION FOR PRODUCTS LIST
$limit = 5; // products per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// FETCH ALL PRODUCTS FROM API
$allProducts = apiRequest('/seller/products');
$allProducts = is_array($allProducts) ? $allProducts : [];

// CALCULATE TOTAL STOCK AND SALES
$totalStock = 0;
$totalSales = 0;
foreach ($allProducts as $prod) {
    $totalStock += $prod['stock'] ?? 0;
    $totalSales += $prod['sales'] ?? 0;
}

// SLICE PRODUCTS ARRAY FOR PAGINATION
$products = array_slice($allProducts, $offset, $limit);
$totalProducts = count($allProducts);
$totalPages = ceil($totalProducts / $limit);

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-5xl mx-auto p-6">

    <p class="mb-4 font-medium">
        Stock: <?= $totalStock ?> | Sales: <?= $totalSales ?>
    </p>

    <h2 class="text-xl mb-4">My Products</h2>

    <a href="product-create.php"
       class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">
        Add Product
    </a>

    <?php if (!empty($products)): ?>

        <?php foreach ($products as $p): ?>
            <div class="bg-white p-4 mt-2 rounded shadow flex justify-between items-center">
                <div>
                    <strong><?= htmlspecialchars($p['title']) ?></strong>
                    <span class="text-sm text-gray-500">(<?= htmlspecialchars($p['status']) ?>)</span>
                </div>
                <div class="space-x-2">
                    <a href="product-edit.php?id=<?= $p['id'] ?>"
                       class="bg-blue-600 text-white px-3 py-1 rounded text-sm">
                        Edit
                    </a>
                    <a href="product-delete.php?id=<?= $p['id'] ?>"
                       onclick="return confirm('Are you sure you want to delete this product?');"
                       class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                        Delete
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="mt-6 flex justify-center space-x-2">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>"
                       class="px-3 py-1 rounded <?= $i === $page ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>

        <div class="bg-white p-6 mt-4 rounded shadow text-center text-gray-500">
            <p class="text-lg font-medium">No products yet</p>
            <p class="text-sm">Add your first product to start selling.</p>
        </div>

    <?php endif; ?>

</div>

<?php include '../components/footer.php'; ?>
