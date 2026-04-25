<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load apiRequest safely
if (!function_exists('apiRequest')) {
    require_once __DIR__ . '/../config/api.php';
}

// Helper: safe API count
function apiCount(string $endpoint): int {
    $res = apiRequest($endpoint);
    if (!is_array($res)) return 0;
    // Handle paginated response { "total": X, "data": [...] }
    if (isset($res['total'])) return (int)$res['total'];
    // Handle simple array [...]
    return count($res);
}

// User info
$user = $_SESSION['user'] ?? null;
$userRole = $user['role'] ?? null;
$userName = $user['name'] ?? '';
$userId   = $user['id'] ?? null;

// Counts
$cartCount = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
$pendingOrdersCount = 0;
$sellerCancellationsCount = 0;
$pendingSellersCount = 0;

// API calls (ONCE)
if ($userRole === 'admin') {
    $pendingOrdersCount = apiCount('/orders?status=pending');
    $pendingSellersCount = apiCount('/admin/users?role=seller&approval_status=pending');
    
    $pendingProductsRes = apiRequest('/products?status=pending');
    $pendingProductsCount = $pendingProductsRes['total'] ?? 0;
}

if ($userRole === 'seller' && $userId) {
    $sellerCancellationsCount = apiCount('/cancellations?seller_id=' . $userId);
}
?>

<nav class="bg-orange-600 text-white p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">

        <!-- Logo -->
        <a href="/orange/orangeshop-frontend/index.php"
           class="font-bold text-lg">
           Infinity Gadgets
        </a>

        <!-- Hamburger (Mobile) -->
        <button id="menuBtn"
                class="md:hidden focus:outline-none text-2xl">
            ☰
        </button>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center space-x-2">
            <?php include __DIR__ . '/navbar-links.php'; ?>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden mt-4 space-y-2">
        <?php include __DIR__ . '/navbar-links.php'; ?>
    </div>
</nav>

<style>
.badge {
    background: red;
    color: white;
    border-radius: 9999px;
    padding: 0 6px;
    font-size: 0.75rem;
    position: absolute;
    top: -6px;
    right: -8px;
}
</style>

<script>
document.getElementById('menuBtn')?.addEventListener('click', function () {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>
