<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/api.php';

requireAuth('admin');

$success = '';
$error = '';
$editId = $_GET['id'] ?? null;
$categoryToEdit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        // DELETE SELECTED CATEGORY
        $response = apiRequest(
            '/categories',
            'DELETE',
            ['id' => filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT)]
        );

        if (isset($response['message']) && strpos(strtolower($response['message']), 'deleted') !== false) {
            $success = 'Category deleted successfully.';
        } else {
            $error = $response['message'] ?? 'Failed to delete category.';
        }
    } elseif (!empty($_POST['id'])) {
        // UPDATE EXISTING CATEGORY DETAILS
        $response = apiRequest(
            '/categories',
            'PUT',
            [
                'id' => filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT),
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'])
            ]
        );

        if (isset($response['message']) && strpos(strtolower($response['message']), 'update') !== false) {
            $success = 'Category updated successfully.';
        } else {
            $error = $response['message'] ?? 'Failed to update category.';
        }
    } else {
        // CREATE A NEW CATEGORY
        $response = apiRequest(
            '/categories',
            'POST',
            [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'])
            ]
        );

        if (isset($response['message']) && strpos(strtolower($response['message']), 'create') !== false) {
            $success = 'Category added successfully.';
        } else {
            $error = $response['message'] ?? 'Failed to add category.';
        }
    }
}

// FETCH CATEGORY TO EDIT IF ID IS SET AND NO SUCCESSFUL UPDATE JUST OCCURRED
if ($editId && empty($success)) { // Don't fetch if we just updated it successfully, user can click edit again if needed
    $res = apiRequest('/categories?id=' . urlencode($editId));
    if (!isset($res['message'])) {
        $categoryToEdit = $res;
    }
}

// ALWAYS FETCH ALL CATEGORIES FOR THE LIST VIEW
$categories = apiRequest('/categories');

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="container mx-auto p-6">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Add / Edit Form -->
        <div class="w-full md:w-1/3">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4"><?= $categoryToEdit ? 'Edit Category' : 'Add New Category' ?></h2>

                <?php if (!empty($success)): ?>
                    <div class="bg-green-100 text-green-700 border border-green-300 p-3 rounded mb-4"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="bg-red-100 text-red-700 border border-red-300 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="add-category.php">
                    <?php if ($categoryToEdit): ?>
                        <input type="hidden" name="id" value="<?= $categoryToEdit['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Category Name*</label>
                        <input type="text" name="name" required class="w-full border-gray-300 border rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500" value="<?= htmlspecialchars($categoryToEdit['name'] ?? '') ?>">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 border rounded-lg p-2 focus:ring-orange-500 focus:border-orange-500"><?= htmlspecialchars($categoryToEdit['description'] ?? '') ?></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button class="bg-orange-600 text-white px-5 py-2 rounded shadow hover:bg-orange-700">
                            <?= $categoryToEdit ? 'Update Category' : 'Add Category' ?>
                        </button>
                        <?php if ($categoryToEdit): ?>
                            <a href="add-category.php" class="bg-gray-400 text-white px-5 py-2 rounded shadow hover:bg-gray-500">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Categories List -->
        <div class="w-full md:w-2/3">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Existing Categories</h2>
                
                <?php if (empty($categories) || isset($categories['message'])): ?>
                    <p class="text-gray-500 italic">No categories found.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-gray-700">
                                    <th class="p-3 border-b border-gray-200">ID</th>
                                    <th class="p-3 border-b border-gray-200">Name</th>
                                    <th class="p-3 border-b border-gray-200">Description</th>
                                    <th class="p-3 border-b border-gray-200 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-3 border-b border-gray-200 text-gray-600"><?= $cat['id'] ?></td>
                                        <td class="p-3 border-b border-gray-200 font-medium text-gray-800"><?= htmlspecialchars($cat['name']) ?></td>
                                        <td class="p-3 border-b border-gray-200 text-gray-600 text-sm"><?= htmlspecialchars($cat['description'] ?? '') ?></td>
                                        <td class="p-3 border-b border-gray-200 text-right">
                                            <div class="flex justify-end gap-3 items-center">
                                                <a href="add-category.php?id=<?= $cat['id'] ?>" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                                <form method="POST" action="add-category.php" class="inline" onsubmit="return confirm('WARNING: Are you sure you want to delete the category \'<?= htmlspecialchars(addslashes($cat['name'])) ?>\'?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php include '../components/footer.php'; ?>
