<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: users.php');
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = apiRequest(
        '/admin/users',
        'PUT',
        [
            'id' => filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT),
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'role' => $_POST['role'],
            'phone' => $_POST['phone'] ?? '',
            'address' => $_POST['address'] ?? '',
            'approval_status' => $_POST['approval_status']
        ]
    );

    if (isset($response['message']) && strpos(strtolower($response['message']), 'update') !== false) {
        $success = 'User profile updated successfully.';
    } else {
        $error = $response['message'] ?? 'Failed to update user profile.';
    }
}

// FETCH TARGET USER DATA FOR EDITING
$targetUser = apiRequest('/admin/users?id=' . urlencode($id));

if (isset($targetUser['message'])) {
    // MEANING USER NOT FOUND OR ERROR occurred
    echo "User not found or error retrieving data.";
    exit;
}

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-2xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Edit <?= ucfirst(htmlspecialchars($targetUser['role'])) ?> Profile</h2>
        <a href="users.php?role=<?= urlencode($targetUser['role']) ?>" class="text-blue-600 hover:underline">&larr; Back to Users</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <?php if (!empty($success)): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($targetUser['id']) ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($targetUser['name']) ?>" required class="w-full border border-gray-300 rounded p-2 focus:ring-orange-500 focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($targetUser['email']) ?>" required class="w-full border border-gray-300 rounded p-2 focus:ring-orange-500 focus:border-orange-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Role</label>
                    <select name="role" class="w-full border border-gray-300 rounded p-2 focus:ring-orange-500 focus:border-orange-500">
                        <option value="buyer" <?= $targetUser['role'] === 'buyer' ? 'selected' : '' ?>>Buyer</option>
                        <option value="seller" <?= $targetUser['role'] === 'seller' ? 'selected' : '' ?>>Seller</option>
                        <option value="admin" <?= $targetUser['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Approval Status</label>
                    <select name="approval_status" class="w-full border border-gray-300 rounded p-2 focus:ring-orange-500 focus:border-orange-500">
                        <option value="approved" <?= $targetUser['approval_status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="pending" <?= $targetUser['approval_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="rejected" <?= $targetUser['approval_status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($targetUser['phone'] ?? '') ?>" class="w-full border border-gray-300 rounded p-2 focus:ring-orange-500 focus:border-orange-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1">Physical Address</label>
                <textarea name="address" rows="3" class="w-full border border-gray-300 rounded p-2 focus:ring-orange-500 focus:border-orange-500"><?= htmlspecialchars($targetUser['address'] ?? '') ?></textarea>
            </div>

            <div class="flex justify-end gap-3">
                <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded hover:bg-orange-700 shadow hidden md:inline-block">Save Changes</button>
                <!-- For mobile fallback display block -->
                <button type="submit" class="w-full md:hidden bg-orange-600 text-white px-6 py-2 rounded hover:bg-orange-700 shadow">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php include '../components/footer.php'; ?>
