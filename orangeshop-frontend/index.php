<?php
require_once 'config/config.php';
require_once 'config/api.php';

/* -------------------------
   Pagination & Search
------------------------- */
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 12;
$search = $_GET['search'] ?? '';
$categoryId = $_GET['category'] ?? '';

$query = http_build_query([
    'page'     => $page,
    'limit'    => $limit,
    'search'   => $search,
    'category' => $categoryId
]);

$response = apiRequest('/products?' . $query);

$products = $response['products'] ?? [];
$total    = $response['total'] ?? 0;
$totalPages = ceil($total / $limit);

// Fetch categories for the select dropdown
$categories = apiRequest('/categories');

include 'components/header.php';
include 'components/navbar.php';
?>

<div class="max-w-7xl mx-auto p-6">

    <div class="flex items-center gap-3 mb-6">
        <!-- 3-Line Category Toggle -->
        <button id="categoryToggleBtn" class="text-gray-600 hover:text-orange-600 focus:outline-none p-2 rounded-full hover:bg-gray-100 transition-colors" title="Categories">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <h1 class="text-2xl font-bold">Products</h1>
    </div>

    <!-- Category Sidebar (Hidden by default, slides in from left) -->
    <div id="categorySidebar" class="fixed inset-y-0 left-0 w-72 bg-white shadow-2xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto">
        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h2 class="text-lg font-bold text-gray-800">Shop by Category</h2>
            <button id="closeSidebarBtn" class="text-gray-400 hover:text-red-500 text-3xl font-bold leading-none focus:outline-none">&times;</button>
        </div>
        <ul class="p-3 space-y-1">
            <li>
                <a href="index.php<?= !empty($search) ? '?search=' . urlencode($search) : '' ?>" 
                   class="block px-4 py-3 rounded-lg transition-colors <?= empty($categoryId) ? 'bg-orange-50 text-orange-600 font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-orange-600' ?>">
                   All Products
                </a>
            </li>
            <?php if (is_array($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="?category=<?= $cat['id'] ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>" 
                           class="block px-4 py-3 rounded-lg transition-colors <?= $categoryId == $cat['id'] ? 'bg-orange-50 text-orange-600 font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-orange-600' ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
    
    <!-- Sidebar Overlay for closing when clicked outside -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-40 z-40 hidden transition-opacity duration-300 backdrop-blur-sm"></div>

    <!-- 🔍 SEARCH -->
    <form method="GET" class="mb-6 flex gap-2">
        <?php if (!empty($categoryId)): ?>
            <input type="hidden" name="category" value="<?= htmlspecialchars($categoryId) ?>">
        <?php endif; ?>
        <div class="relative flex-1">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input
                type="text"
                name="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search products..."
                class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all shadow-sm"
            >
        </div>
        <button
            class="bg-orange-600 text-white px-8 py-3 rounded-lg hover:bg-orange-700 shadow flex-shrink-0 transition-colors font-medium"
        >
            Search
        </button>
    </form>

    <?php if (empty($products)): ?>
        <p class="text-gray-500">No products found.</p>
    <?php else: ?>

        <!-- 🛒 PRODUCT GRID (3×4) -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($products as $product): ?>
                <div class="border rounded-lg p-4 bg-white shadow">
                    <img
                        src="<?= htmlspecialchars($product['image']) ?>"
                        alt="<?= htmlspecialchars($product['title']) ?>"
                        class="h-40 w-full object-cover rounded mb-3"
                    >

                    <h3 class="font-semibold text-lg mb-1">
                        <?= htmlspecialchars($product['title']) ?>
                    </h3>

                    <div class="flex justify-between items-center mb-2">
                        <p class="text-orange-600 font-bold">
                            ৳<?= number_format((float)$product['price'], 2) ?>
                        </p>
                        <div class="mt-1">
                            <?php if ($product['stock'] > 5): ?>
                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded-full border border-green-200 shadow-sm whitespace-nowrap">
                                    <span class="inline-block w-2 h-2 mr-1 bg-green-500 rounded-full animate-pulse"></span>In Stock (<?= (int)$product['stock'] ?>)
                                </span>
                            <?php elseif ($product['stock'] > 0): ?>
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-1 rounded-full border border-yellow-200 shadow-sm whitespace-nowrap">
                                    <span class="inline-block w-2 h-2 mr-1 bg-yellow-500 rounded-full"></span>Low Stock (<?= (int)$product['stock'] ?>)
                                </span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-1 rounded-full border border-red-200 shadow-sm whitespace-nowrap">
                                    <span class="inline-block w-2 h-2 mr-1 bg-red-500 rounded-full"></span>Out of Stock
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mb-2">
                        <?= htmlspecialchars(substr($product['description'], 0, 60)) ?>...
                    </p>

                    <a
                        href="product.php?id=<?= $product['id'] ?>"
                        class="block text-center bg-orange-600 text-white py-2 rounded hover:bg-orange-700"
                    >
                        View Details
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 📄 PAGINATION -->
        <div class="flex justify-center mt-8 gap-2">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a
                    href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($categoryId) ?>"
                    class="px-4 py-2 rounded border
                        <?= $i == $page ? 'bg-orange-600 text-white' : 'bg-white' ?>"
                >
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>

    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('categorySidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('categoryToggleBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        // Small delay to allow display change before opacity change
        overlay.classList.remove('hidden');
        setTimeout(() => overlay.classList.add('opacity-100'), 10);
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.remove('opacity-100');
        setTimeout(() => overlay.classList.add('hidden'), 300);
        document.body.style.overflow = '';
    }

    toggleBtn.addEventListener('click', openSidebar);
    closeBtn.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);
});
</script>

<?php include 'components/footer.php'; ?>
