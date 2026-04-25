<?php
require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin');

// HANDLE STATUS APPROVAL/REJECTION VIA POST INSTEAD OF GET
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'status') {
    $res = apiRequest('/admin/users?action=status', 'PUT', [
        'id' => filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT),
        'approval_status' => $_POST['approval_status']
    ]);
    if (isset($res['message']) && strpos(strtolower($res['message']), 'update') !== false) {
        $success = "User status updated.";
    } else {
        $error = $res['message'] ?? "Failed to update status.";
    }
}

// FETCH USERS FILTERED BY ROLE
$role = $_GET['role'] ?? 'buyer';
$users = apiRequest('/admin/users?role=' . urlencode($role), 'GET');

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-6xl mx-auto p-6">
    <h2 class="text-2xl mb-4 font-bold">User Management</h2>

    <?php if (!empty($success)): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="mb-6 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
            <li class="mr-2">
                <a href="?role=buyer" class="inline-block p-4 border-b-2 rounded-t-lg <?= $role === 'buyer' ? 'text-orange-600 border-orange-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">Buyers</a>
            </li>
            <li class="mr-2">
                <a href="?role=seller" class="inline-block p-4 border-b-2 rounded-t-lg <?= $role === 'seller' ? 'text-orange-600 border-orange-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">Sellers</a>
            </li>
            <li class="mr-2">
                <a href="?role=admin" class="inline-block p-4 border-b-2 rounded-t-lg <?= $role === 'admin' ? 'text-orange-600 border-orange-600' : 'border-transparent hover:text-gray-600 hover:border-gray-300' ?>">Admins</a>
            </li>
        </ul>
    </div>

    <!-- Users List Area -->
    <?php if (empty($users) || isset($users['message'])): ?>
        <p class="text-gray-500 italic">No users found for this role.</p>
    <?php else: ?>
        <div class="grid gap-4">
            <?php foreach ($users as $u): ?>
                <div class="bg-white p-4 rounded shadow flex flex-col md:flex-row justify-between items-center border-l-4 <?= $u['approval_status'] === 'pending' ? 'border-yellow-400' : ($u['approval_status'] === 'rejected' ? 'border-red-500' : 'border-green-500') ?>">
                    <div class="mb-3 md:mb-0">
                        <div class="flex items-center gap-3">
                            <p class="font-semibold text-lg"><?= htmlspecialchars($u['name']) ?></p>
                            <?php if ($u['approval_status'] === 'pending'): ?>
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Pending Approval</span>
                            <?php elseif ($u['approval_status'] === 'rejected'): ?>
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Rejected</span>
                            <?php else: ?>
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Active</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-gray-500"><?= htmlspecialchars($u['email']) ?> &mdash; Joined: <?= date('M d, Y', strtotime($u['created_at'])) ?></p>
                    </div>

                    <div class="flex items-center flex-wrap gap-2">
                        <?php if ($role === 'seller' && $u['approval_status'] === 'pending'): ?>
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="status">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="approval_status" value="approved">
                                <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 border border-green-600">Accept</button>
                            </form>
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="status">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="approval_status" value="rejected">
                                <button class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 border border-red-600" onclick="return confirm('Reject this seller?');">Reject</button>
                            </form>
                        <?php endif; ?>
                        
                        <a href="user-edit.php?id=<?= $u['id'] ?>" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 border border-blue-600">Edit Details</a>

                        <form method="POST" action="user-delete.php" class="inline" onsubmit="return confirm('WARNING: This will permanently delete the user and all their data (orders/products). Are you sure?');">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button class="bg-white text-red-600 px-3 py-1 rounded text-sm hover:bg-red-50 border border-red-200 shadow-sm">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../components/footer.php'; ?>
