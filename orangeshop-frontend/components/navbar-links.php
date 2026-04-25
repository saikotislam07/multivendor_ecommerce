<?php if ($user): ?>

    <!-- Buyer -->
    <?php if ($userRole === 'buyer'): ?>
        <a href="/orange/orangeshop-frontend/buyer/dashboard.php" class="btn btn-primary">Dashboard</a>
        <a href="/orange/orangeshop-frontend/buyer/orders.php" class="btn btn-primary">My Orders</a>
        <a href="/orange/orangeshop-frontend/cart.php" class="btn btn-primary">
            Cart (<?= $cartCount ?>)
        </a>
    <?php endif; ?>

    <!-- Seller -->
    <?php if ($userRole === 'seller'): ?>
        <a href="/orange/orangeshop-frontend/seller/dashboard.php" class="btn btn-primary">Dashboard</a>
        <a href="/orange/orangeshop-frontend/seller/products.php" class="btn btn-primary">Products</a>
        <a href="/orange/orangeshop-frontend/seller/product-create.php" class="btn btn-primary">Add Product</a>

        <a href="/orange/orangeshop-frontend/seller/orders.php"
           class="btn btn-primary relative">
            Orders
            <?php if ($pendingOrdersCount > 0): ?>
                <span class="badge"><?= $pendingOrdersCount ?></span>
            <?php endif; ?>
        </a>
        <!-- 
        <a href="/orange/orangeshop-frontend/seller/cancellations.php"
           class="btn btn-primary relative">
            Cancellations
            <?php if ($sellerCancellationsCount > 0): ?>
                <span class="badge"><?= $sellerCancellationsCount ?></span>
            <?php endif; ?>
        </a> 
         -->
    <?php endif; ?>

    <!-- Admin -->
    <?php if ($userRole === 'admin'): ?>
        <a href="/orange/orangeshop-frontend/admin/dashboard.php" class="btn btn-primary">Dashboard</a>
        <a href="/orange/orangeshop-frontend/admin/products.php" class="btn btn-primary relative">
            Products
            <?php if ($pendingProductsCount > 0): ?>
                <span class="badge"><?= $pendingProductsCount ?></span>
            <?php endif; ?>
        </a>
        <a href="/orange/orangeshop-frontend/admin/add-category.php" class="btn btn-primary">Add Category</a>
        <a href="/orange/orangeshop-frontend/admin/users.php?role=seller" class="btn btn-primary relative">
            User Management
            <?php if ($pendingSellersCount > 0): ?>
                <span class="badge"><?= $pendingSellersCount ?></span>
            <?php endif; ?>
        </a>
        <!--
        <a href="/orange/orangeshop-frontend/admin/search-failures.php" class="btn btn-primary">Search Gaps</a>
        -->
        <a href="/orange/orangeshop-frontend/admin/analytics.php" class="btn btn-primary">Analytics</a>

        <a href="/orange/orangeshop-frontend/admin/orders.php"
           class="btn btn-primary relative">
            Orders
            <?php if ($pendingOrdersCount > 0): ?>
                <span class="badge"><?= $pendingOrdersCount ?></span>
            <?php endif; ?>
        </a>
    <?php endif; ?>

    <!-- User -->
    <span class="ml-2"><?= htmlspecialchars($userName) ?></span>
    <a href="/orange/orangeshop-frontend/auth/logout.php" class="btn btn-primary ml-2">
        Logout
    </a>

<?php else: ?>
    <a href="/orange/orangeshop-frontend/auth/login.php" class="btn btn-primary">Login</a>
    <a href="/orange/orangeshop-frontend/auth/register.php" class="btn btn-primary">Register</a>
<?php endif; ?>
