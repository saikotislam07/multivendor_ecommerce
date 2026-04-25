<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/config.php';
require_once '../config/api.php';

requireAuth('admin');

// FETCH PENDING PRODUCTS FOR APPROVAL
$response = apiRequest('/products?status=pending');
$products = $response['products'] ?? [];

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container p-6">

    <h1 class="text-2xl mb-6">Admin Dashboard</h1>

    <!-- Pending Products Section -->
    <div class="bg-white rounded shadow p-4">

        <h2 class="text-xl mb-4">Pending Products for Approval</h2>

        <?php if (empty($products)): ?>
            <p class="text-gray-500">No pending products.</p>
        <?php else: ?>
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Seller</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['title']) ?></td>
                            <td><?= htmlspecialchars($p['seller_name']) ?></td>
                            <td><?= htmlspecialchars($p['category_name']) ?></td>
                            <td>
                                <span class="badge badge-warning">Pending</span>
                            </td>
                            <td class="text-right space-x-2">

                                <!-- Edit -->
                                <a href="product-edit.php?id=<?= $p['id'] ?>"
                                   class="btn btn-sm bg-blue-600 text-white px-3 py-1 rounded text-sm inline-block">
                                    Edit
                                </a>

                                <!-- Publish -->
                                <form method="POST" action="product-publish.php" class="inline">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button class="btn btn-success btn-sm">Publish</button>
                                </form>

                                <!-- Delete -->
                                <form method="POST" action="product-delete.php" class="inline"
                                      onsubmit="return confirm('Delete this product?')">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <input type="hidden" name="seller_id" value="<?= $p['seller_id'] ?>">
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

</div>

<?php include '../components/footer.php'; ?>
