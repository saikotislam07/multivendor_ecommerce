<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/api.php';

requireAuth('seller');

$user = currentUser();

// HANDLE NEW PRODUCT SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payload = [
        'seller_id'   => $user['id'],
        'category_id' => (int)$_POST['category_id'],
        'title'       => trim($_POST['title']),
        'description' => trim($_POST['description']),
        'price'       => (float)$_POST['price'],
        'stock'       => (int)$_POST['stock'],
        'image'       => trim($_POST['image'])
    ];

    // SEND JSON PAYLOAD TO PRODUCTS API
    $response = apiRequest(
        '/products',
        'POST',
        $payload,
        false // 🔥 SEND JSON
    );

    if (isset($response['id'])) {
        $success = 'Product submitted. Waiting for admin approval.';
    } else {
        $error = $response['message'] ?? 'Failed to create product.';
    }
}

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container">
    <div class="card max-w-xl mx-auto">
        <h2 class="mb-4">Add Product</h2>

        <?php if (!empty($success)): ?>
            <div class="alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">

            <input type="text" name="title" placeholder="Product title" required>

            <textarea name="description" placeholder="Description"></textarea>

            <input type="number" step="0.01" name="price" placeholder="Price" required>

            <input type="number" name="stock" placeholder="Stock" required>

            <input type="url" name="image" placeholder="Image URL">

            <select name="category_id" required>
                <option value="">Select category</option>
                <?php foreach (apiRequest('/categories') as $c): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="btn btn-primary w-full">Create Product</button>
        </form>
    </div>
</div>

<?php include '../components/footer.php'; ?>
