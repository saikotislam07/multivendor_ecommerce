<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

// SETUP PAGINATION FOR PRODUCTS
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// FETCH ALL PRODUCTS REGARDLESS OF STATUS
$response = apiRequest('/products?page=' . $page . '&limit=' . $limit . '&status=');
$products = $response['products'] ?? [];
$totalPages = $response['pages'] ?? 1;

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">All Products</h1>
        <a href="dashboard.php" class="text-orange-600 hover:underline text-sm">← Back to Dashboard</a>
    </div>

    <?php if (empty($products)): ?>
        <div class="bg-white rounded shadow p-6 text-center text-gray-500">
            <p class="text-lg font-medium">No products found.</p>
        </div>
    <?php else: ?>
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="table w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left p-3">ID</th>
                        <th class="text-left p-3">Product</th>
                        <th class="text-left p-3">Seller</th>
                        <th class="text-left p-3">Category</th>
                        <th class="text-left p-3">Price</th>
                        <th class="text-left p-3">Stock</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-right p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr class="border-t">
                            <td class="p-3 text-gray-500">#<?= $p['id'] ?></td>
                            <td class="p-3">
                                <div class="flex items-center space-x-2">
                                    <?php if (!empty($p['image'])): ?>
                                        <img src="<?= htmlspecialchars($p['image']) ?>"
                                             class="w-10 h-10 rounded object-cover"
                                             onerror="this.style.display='none'"
                                             alt="">
                                    <?php endif; ?>
                                    <span class="font-medium"><?= htmlspecialchars($p['title']) ?></span>
                                </div>
                            </td>
                            <td class="p-3 text-gray-600"><?= htmlspecialchars($p['seller_name'] ?? 'N/A') ?></td>
                            <td class="p-3 text-gray-600"><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></td>
                            <td class="p-3">$<?= number_format($p['price'], 2) ?></td>
                            <td class="p-3 <?= $p['stock'] <= 0 ? 'text-red-600 font-bold' : '' ?>">
                                <?= $p['stock'] ?>
                            </td>
                            <td class="p-3">
                                <?php
                                    $statusColors = [
                                        'published' => 'bg-green-100 text-green-700',
                                        'pending'   => 'bg-yellow-100 text-yellow-700',
                                        'rejected'  => 'bg-red-100 text-red-700',
                                    ];
                                    $statusClass = $statusColors[$p['status']] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="<?= $statusClass ?> text-xs font-semibold px-2 py-1 rounded-full">
                                    <?= htmlspecialchars(ucfirst($p['status'])) ?>
                                </span>
                            </td>
                            <td class="p-3 text-right space-x-1">
                                <!-- Edit -->
                                <a href="product-edit.php?id=<?= $p['id'] ?>"
                                   class="bg-blue-600 text-white px-3 py-1 rounded text-sm inline-block">
                                    Edit
                                </a>

                                <!-- Delete -->
                                <form method="POST" action="product-delete.php" class="inline"
                                      onsubmit="return confirm('Delete this product?')">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="seller_id" value="<?= $p['seller_id'] ?>">
                                    <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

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
    <?php endif; ?>
</div>

<?php include '../components/footer.php'; ?>
