<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/api.php';

requireAuth('seller');

$user = currentUser();
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$productId) {
    header('Location: products.php');
    exit;
}

// FETCH CURRENT PRODUCT DATA FROM API
$product = apiRequest('/products?id=' . $productId);

if (!$product || (isset($product['seller_id']) && $product['seller_id'] != $user['id'])) {
    header('Location: products.php');
    exit;
}

// HANDLE PRODUCT UPDATE FORM SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = [
        'id'          => $productId,
        'seller_id'   => $user['id'],
        'category_id' => (int)$_POST['category_id'],
        'title'       => trim($_POST['title']),
        'description' => trim($_POST['description']),
        'price'       => (float)$_POST['price'],
        'stock'       => (int)$_POST['stock'],
        'image'       => trim($_POST['image'])
    ];

    $response = apiRequest('/products', 'PUT', $payload);

    if (isset($response['message']) && strpos($response['message'], 'successfully') !== false) {
        $success = 'Product updated successfully!';
        // REFRESH PRODUCT DATA ON SUCCESS
        $product = apiRequest('/products?id=' . $productId);
    } else {
        $error = $response['message'] ?? 'Failed to update product.';
    }
}

$categories = apiRequest('/categories');
$categories = is_array($categories) ? $categories : [];

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container">
    <div class="card max-w-xl mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h2 class="mb-0">Edit Product</h2>
            <a href="products.php" class="text-orange-600 hover:underline text-sm">← Back to Products</a>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert-success mb-4"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert-error mb-4"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Current Image Preview -->
        <?php if (!empty($product['image'])): ?>
            <div class="mb-4">
                <label class="text-sm text-gray-500">Current Image</label>
                <img src="<?= htmlspecialchars($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['title']) ?>"
                     class="w-32 h-32 object-cover rounded border mt-1"
                     onerror="this.style.display='none'">
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">

            <div>
                <label for="title">Product Title</label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($product['title'] ?? '') ?>"
                       placeholder="Product title" required>
            </div>

            <div>
                <label for="description">Description</label>
                <textarea id="description" name="description"
                          rows="3"
                          placeholder="Description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-2">
                <div>
                    <label for="price">Price ($)</label>
                    <input type="number" step="0.01" id="price" name="price"
                           value="<?= htmlspecialchars($product['price'] ?? '') ?>"
                           placeholder="Price" required>
                </div>
                <div>
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock"
                           value="<?= htmlspecialchars($product['stock'] ?? '') ?>"
                           placeholder="Stock" required>
                </div>
            </div>

            <div>
                <label for="image">Image URL</label>
                <input type="url" id="image" name="image"
                       value="<?= htmlspecialchars($product['image'] ?? '') ?>"
                       placeholder="Image URL">
            </div>

            <div>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= (isset($product['category_id']) && $product['category_id'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex space-x-2">
                <button class="btn btn-primary w-full">Update Product</button>
            </div>
        </form>
    </div>
</div>

<?php include '../components/footer.php'; ?>
